<?php

namespace App\Http\Controllers;

use App\Mail\Newsletter\MotorSoldMail;
use App\Mail\Newsletter\NewMotorsMail;
use App\Mail\Newsletter\PriceDropMail;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Motor;
use App\Models\NewsletterLog;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Админка: подписчики рассылки, статистика, предпросмотр и тестовая отправка писем. */
class SubscriberController extends Controller
{
    private const PREVIEW_TYPES = ['new', 'digest', 'price_drop', 'sold'];

    public function index(Request $request)
    {
        $status = $request->input('status', 'active');
        $search = trim((string) $request->input('q'));

        $subscribers = Subscriber::query()
            ->withCount('watches')
            ->when($status === 'active', fn ($q) => $q->whereNull('unsubscribed_at'))
            ->when($status === 'unsubscribed', fn ($q) => $q->whereNotNull('unsubscribed_at'))
            ->when($search !== '', fn ($q) => $q->where('email', 'like', '%' . $search . '%'))
            ->latest()
            ->paginate(50)
            ->withQueryString();

        $stats = [
            'active' => Subscriber::active()->count(),
            'new_motors' => Subscriber::active()->where('wants_new_motors', true)->count(),
            'watchers' => Subscriber::active()->has('watches')->count(),
            'unsubscribed' => Subscriber::whereNotNull('unsubscribed_at')->count(),
            'last_30_days' => Subscriber::active()->where('created_at', '>=', now()->subDays(30))->count(),
            'sent_30_days' => NewsletterLog::where('created_at', '>=', now()->subDays(30))
                ->selectRaw('type, count(*) as cnt')->groupBy('type')->pluck('cnt', 'type'),
        ];

        // самые «отслеживаемые» мотоциклы — сигнал, к каким есть интерес
        $topWatched = Motor::has('watches')
            ->withCount('watches')
            ->orderByDesc('watches_count')
            ->take(10)
            ->get(['id', 'name', 'price']);

        $brands = Brand::pluck('name', 'id');
        $categories = Category::pluck('name', 'id');

        return view('admin.subscriber.index', compact('subscribers', 'stats', 'status', 'search', 'topWatched', 'brands', 'categories'));
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return redirect()->back()->with('success', 'Feliratkozó törölve: ' . $subscriber->email);
    }

    public function export(): StreamedResponse
    {
        $filename = 'feliratkozok-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM, чтобы Excel правильно показал венгерские буквы
            fputcsv($out, ['E-mail', 'Új motorok', 'Figyelt motorok', 'Forrás', 'Feliratkozás', 'IP', 'Leiratkozás'], ';');

            Subscriber::withCount('watches')->orderBy('id')->chunk(500, function ($subscribers) use ($out) {
                foreach ($subscribers as $s) {
                    fputcsv($out, [
                        $s->email,
                        $s->wants_new_motors ? 'igen' : 'nem',
                        $s->watches_count,
                        $s->source,
                        optional($s->consent_at)->format('Y-m-d H:i'),
                        $s->consent_ip,
                        optional($s->unsubscribed_at)->format('Y-m-d H:i'),
                    ], ';');
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Предпросмотр письма в браузере. */
    public function preview(string $type)
    {
        abort_unless(in_array($type, self::PREVIEW_TYPES, true), 404);

        return $this->previewMail($type, $this->previewSubscriber(auth()->user()->email));
    }

    /** Тестовое письмо на email администратора (сразу, мимо очереди). */
    public function sendTest(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(self::PREVIEW_TYPES)],
            'email' => 'required|email',
        ]);

        $mail = $this->previewMail($data['type'], $this->previewSubscriber($data['email']));

        if (!$mail) {
            return redirect()->back()->with('error', 'Nincs motor az előnézethez.');
        }

        try {
            // Mailable::send() отправляет сразу, даже если класс реализует ShouldQueue
            $mail->to($data['email'])->send(Mail::mailer());
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'A küldés nem sikerült: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Tesztlevél elküldve: ' . $data['email']);
    }

    /**
     * Несохранённый подписчик для предпросмотра: ссылки отписки в тестовом письме никуда не ведут
     * (token не существует в базе), реальные подписчики не затрагиваются.
     */
    private function previewSubscriber(string $email): Subscriber
    {
        $subscriber = new Subscriber(['email' => $email]);
        $subscriber->token = 'elonezet';

        return $subscriber;
    }

    private function previewMail(string $type, Subscriber $subscriber)
    {
        $motors = Motor::latest()->take(3)->get();

        if ($motors->isEmpty()) {
            abort(404, 'Nincs motor az előnézethez.');
        }

        $motor = $motors->first();

        return match ($type) {
            'new' => new NewMotorsMail($subscriber, $motors->take(1)),
            'digest' => new NewMotorsMail($subscriber, $motors),
            'price_drop' => new PriceDropMail($subscriber, $motor, (int) round($motor->price * 1.08, -4)),
            'sold' => new MotorSoldMail($subscriber, $motor, Motor::suggestionsFor($motor, 3)),
        };
    }
}
