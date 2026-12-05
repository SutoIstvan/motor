<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Motor;
use App\Models\MotorWatch;
use App\Models\Subscriber;
use App\Support\Turnstile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Публичная часть рассылки: подписка (главная, футер, каталог, страница мотоцикла),
 * настройки и отписка по секретной ссылке из письма.
 */
class NewsletterController extends Controller
{
    public const SOURCES = ['home', 'footer', 'catalog', 'motor'];

    public function subscribe(Request $request)
    {
        $this->dropEmptyFilters($request);

        $data = $request->validate([
            'email' => 'required|string|email|max:191',
            'consent' => 'accepted',
            'source' => ['required', Rule::in(self::SOURCES)],
            'motor_id' => 'nullable|integer|exists:motors,id',
            'wants_new_motors' => 'nullable|boolean',
            'brand_ids' => 'nullable|array|max:100',
            'brand_ids.*' => 'integer|exists:brands,id',
            'category_ids' => 'nullable|array|max:100',
            'category_ids.*' => 'integer|exists:categories,id',
            'max_price' => 'nullable|integer|min:0|max:100000000',
            // ловушка для ботов: поле скрыто, человек его не заполняет
            'website' => 'nullable|max:0',
        ], [
            'email.required' => 'Kérjük, adja meg e-mail címét.',
            'email.email' => 'Kérjük, érvényes e-mail címet adjon meg.',
            'consent.accepted' => 'A feliratkozáshoz el kell fogadnia az adatkezelési tájékoztatót.',
            'website.max' => 'Hiba történt, kérjük, próbálja újra.',
        ]);

        if (!Turnstile::verify($request->input('cf-turnstile-response'), $request->ip())) {
            throw ValidationException::withMessages([
                'cf-turnstile-response' => 'A robotszűrő ellenőrzése sikertelen. Kérjük, próbálja újra!',
            ]);
        }

        $email = Subscriber::normalizeEmail($data['email']);
        $motor = !empty($data['motor_id']) ? Motor::find($data['motor_id']) : null;

        $subscriber = Subscriber::firstOrNew(['email' => $email]);
        $isNew = !$subscriber->exists;

        if ($isNew || !$subscriber->isActive()) {
            // новая подписка или повторная после отписки — фиксируем новое согласие
            $subscriber->fill([
                'source' => $data['source'],
                'consent_at' => now(),
                'consent_ip' => $request->ip(),
                'unsubscribed_at' => null,
                'wants_new_motors' => false,
            ]);
        }

        if ($motor) {
            // «Árfigyelés»: на новые мотоциклы подписываем, только если человек поставил галочку
            if ($request->boolean('wants_new_motors')) {
                $subscriber->wants_new_motors = true;
            }
        } else {
            $subscriber->wants_new_motors = true;

            // фильтры перезаписываем, только если их задали — подписка из футера не сбрасывает «сохранённый поиск»
            $filters = array_filter([
                'brand_ids' => array_values(array_map('intval', $data['brand_ids'] ?? [])),
                'category_ids' => array_values(array_map('intval', $data['category_ids'] ?? [])),
                'max_price' => $data['max_price'] ?? null,
            ]);

            if ($filters || $isNew) {
                $subscriber->brand_ids = $filters['brand_ids'] ?? null;
                $subscriber->category_ids = $filters['category_ids'] ?? null;
                $subscriber->max_price = $filters['max_price'] ?? null;
            }
        }

        $subscriber->save();

        if ($motor) {
            MotorWatch::firstOrCreate(
                ['subscriber_id' => $subscriber->id, 'motor_id' => $motor->id],
                ['reference_price' => (int) $motor->price]
            );

            $message = 'Köszönjük! E-mailben értesítjük, ha a(z) ' . $motor->name . ' ára csökken, vagy ha elkel.';
        } else {
            $message = 'Köszönjük a feliratkozást! E-mailben értesítjük, amint új motor érkezik.';
        }

        // одинаковый ответ для новых и существующих адресов: нельзя узнать, подписан ли чужой email
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $message]);
        }

        return redirect()->back()->with('newsletter_status', $message);
    }

    public function preferences(string $token)
    {
        $subscriber = $this->findByToken($token);

        if (!$subscriber) {
            return $this->resultPage('A feliratkozás nem található', 'Ez a link már nem érvényes, vagy az adatait korábban töröltük.');
        }

        $subscriber->load(['watches.motor']);

        return view('newsletter.preferences', [
            'menus' => Menu::all(),
            'subscriber' => $subscriber,
            'brands' => Brand::orderBy('name')->get(['id', 'name']),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function updatePreferences(Request $request, string $token)
    {
        $subscriber = $this->findByToken($token) ?? abort(404);
        $this->dropEmptyFilters($request);

        $data = $request->validate([
            'wants_new_motors' => 'nullable|boolean',
            'brand_ids' => 'nullable|array',
            'brand_ids.*' => 'integer|exists:brands,id',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:categories,id',
            'max_price' => 'nullable|integer|min:0|max:100000000',
        ]);

        $subscriber->fill([
            'wants_new_motors' => $request->boolean('wants_new_motors'),
            'brand_ids' => array_values(array_map('intval', $data['brand_ids'] ?? [])) ?: null,
            'category_ids' => array_values(array_map('intval', $data['category_ids'] ?? [])) ?: null,
            'max_price' => $data['max_price'] ?? null,
        ]);

        // изменение настроек отписавшимся = повторная подписка
        if (!$subscriber->isActive() && $subscriber->wants_new_motors) {
            $subscriber->fill(['unsubscribed_at' => null, 'consent_at' => now(), 'consent_ip' => $request->ip()]);
        }

        $subscriber->save();

        return redirect()->route('newsletter.preferences', $token)->with('newsletter_status', 'A beállításokat elmentettük.');
    }

    public function removeWatch(string $token, MotorWatch $watch)
    {
        $subscriber = $this->findByToken($token) ?? abort(404);
        abort_unless($watch->subscriber_id === $subscriber->id, 404);

        $watch->delete();

        return redirect()->route('newsletter.preferences', $token)->with('newsletter_status', 'A motor figyelését kikapcsoltuk.');
    }

    /**
     * Страница отписки по ссылке из письма. Сама по себе не отписывает: почтовые антивирусы
     * и превью ссылок «открывают» GET-ссылки, и человек оказался бы отписан без своего ведома.
     */
    public function unsubscribePage(string $token)
    {
        $subscriber = $this->findByToken($token);

        if (!$subscriber) {
            return $this->resultPage('Leiratkozás', 'Ez az e-mail cím már nem szerepel értesítési listánkon.');
        }

        return view('newsletter.unsubscribe', ['menus' => Menu::all(), 'subscriber' => $subscriber]);
    }

    public function unsubscribe(string $token)
    {
        $subscriber = $this->findByToken($token);
        $subscriber?->unsubscribe();

        return $this->resultPage(
            'Sikeres leiratkozás',
            'A(z) ' . ($subscriber->email ?? 'e-mail') . ' címre több értesítést nem küldünk.',
            $subscriber
        );
    }

    /** RFC 8058: кнопка «Отписаться» в Gmail/Yahoo/Outlook шлёт сюда POST без CSRF-токена. */
    public function oneClickUnsubscribe(string $token)
    {
        $this->findByToken($token)?->unsubscribe();

        return response('OK', 200);
    }

    public function resubscribe(Request $request, string $token)
    {
        $subscriber = $this->findByToken($token) ?? abort(404);

        $subscriber->fill([
            'unsubscribed_at' => null,
            'wants_new_motors' => true,
            'consent_at' => now(),
            'consent_ip' => $request->ip(),
        ])->save();

        return redirect()->route('newsletter.preferences', $token)->with('newsletter_status', 'Újra feliratkozott az értesítésekre.');
    }

    /** GDPR, ст. 17: полное удаление данных подписчика. */
    public function destroy(string $token)
    {
        $this->findByToken($token)?->delete();

        return $this->resultPage('Adatait töröltük', 'E-mail címét és értesítési beállításait véglegesen töröltük rendszerünkből.');
    }

    /** «Minden márka» в select = пустое значение; убираем, чтобы оно не значило «фильтр по пустому». */
    private function dropEmptyFilters(Request $request): void
    {
        foreach (['brand_ids', 'category_ids'] as $key) {
            if ($request->has($key)) {
                $request->merge([$key => array_values(array_filter((array) $request->input($key), fn ($v) => $v !== null && $v !== ''))]);
            }
        }
    }

    private function findByToken(string $token): ?Subscriber
    {
        return Subscriber::where('token', $token)->first();
    }

    private function resultPage(string $title, string $message, ?Subscriber $subscriber = null)
    {
        return view('newsletter.result', [
            'menus' => Menu::all(),
            'title' => $title,
            'message' => $message,
            'subscriber' => $subscriber,
        ]);
    }
}
