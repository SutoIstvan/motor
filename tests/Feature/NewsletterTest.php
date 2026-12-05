<?php

namespace Tests\Feature;

use App\Mail\Newsletter\MotorSoldMail;
use App\Mail\Newsletter\NewMotorsMail;
use App\Mail\Newsletter\PriceDropMail;
use App\Models\Motor;
use App\Models\MotorWatch;
use App\Models\NewsletterLog;
use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Запуск (на отдельной базе в памяти, рабочая БД не трогается):
 *   DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test --filter=NewsletterTest
 */
class NewsletterTest extends TestCase
{
    use RefreshDatabase;

    private int $brandA;
    private int $brandB;
    private int $category;
    private bool $turnstileOk = true;

    protected function setUp(): void
    {
        parent::setUp();

        if (DB::connection()->getDatabaseName() !== ':memory:') {
            $this->markTestSkipped('Csak memóriabeli adatbázison fut: DB_CONNECTION=sqlite DB_DATABASE=:memory:');
        }

        Http::fake(['challenges.cloudflare.com/*' => fn () => Http::response(['success' => $this->turnstileOk])]);
        Mail::fake();

        $this->brandA = DB::table('brands')->insertGetId(['name' => 'Honda']);
        $this->brandB = DB::table('brands')->insertGetId(['name' => 'Yamaha']);
        $this->category = DB::table('categories')->insertGetId(['name' => 'Túra']);
    }

    private function motor(array $attributes = []): Motor
    {
        return Motor::create(array_merge([
            'name' => 'Honda CBR 600RR',
            'price' => 2000000,
            'description' => 'Leírás',
            'short_description' => 'Rövid leírás',
            'cylinders' => 4,
            'cylinders_cm3' => 600,
            'year' => 2019,
            'km' => 12500,
            'performance' => '88',
            'condition' => 'Kitűnő',
            'top' => 0,
            'driver_license' => 'A',
            'main_image' => 'default.png',
            'category_id' => $this->category,
            'brand_id' => $this->brandA,
        ], $attributes));
    }

    private function subscribe(array $data = [])
    {
        return $this->postJson(route('newsletter.subscribe'), array_merge([
            'email' => 'Teszt@Example.com',
            'consent' => '1',
            'source' => 'footer',
            'cf-turnstile-response' => 'token',
        ], $data));
    }

    public function test_subscribe_stores_consent_and_normalizes_email(): void
    {
        $this->subscribe()->assertOk()->assertJson(['ok' => true]);

        $subscriber = Subscriber::sole();
        $this->assertSame('teszt@example.com', $subscriber->email);
        $this->assertTrue($subscriber->wants_new_motors);
        $this->assertNotNull($subscriber->consent_at);
        $this->assertSame('footer', $subscriber->source);
        $this->assertSame(48, strlen($subscriber->token));
    }

    public function test_subscribe_requires_consent_and_rejects_bots(): void
    {
        $this->subscribe(['consent' => null])->assertStatus(422)->assertJsonValidationErrors('consent');
        $this->subscribe(['website' => 'http://spam'])->assertStatus(422)->assertJsonValidationErrors('website');

        $this->turnstileOk = false;
        $this->subscribe()->assertStatus(422)->assertJsonValidationErrors('cf-turnstile-response');

        $this->assertSame(0, Subscriber::count());
    }

    public function test_watch_subscription_does_not_sign_up_for_new_motors_without_checkbox(): void
    {
        $motor = $this->motor();

        $this->subscribe(['source' => 'motor', 'motor_id' => $motor->id])->assertOk();

        $subscriber = Subscriber::sole();
        $this->assertFalse($subscriber->wants_new_motors);
        $this->assertSame(2000000, (int) MotorWatch::sole()->reference_price);

        // повторно с галочкой — подписка на новые включается, слежение не дублируется
        $this->subscribe(['source' => 'motor', 'motor_id' => $motor->id, 'wants_new_motors' => '1'])->assertOk();
        $this->assertTrue($subscriber->fresh()->wants_new_motors);
        $this->assertSame(1, MotorWatch::count());
    }

    public function test_catalog_filters_are_saved_and_footer_does_not_reset_them(): void
    {
        $this->subscribe(['source' => 'catalog', 'brand_ids' => [$this->brandA, ''], 'max_price' => 3000000])->assertOk();
        $this->subscribe(['source' => 'footer'])->assertOk();

        $subscriber = Subscriber::sole();
        $this->assertSame([$this->brandA], $subscriber->brand_ids);
        $this->assertSame(3000000, $subscriber->max_price);
    }

    public function test_new_motors_are_sent_once_grouped_and_filtered(): void
    {
        $all = Subscriber::create(['email' => 'all@example.com']);
        $yamahaOnly = Subscriber::create(['email' => 'yamaha@example.com', 'brand_ids' => [$this->brandB]]);
        $cheap = Subscriber::create(['email' => 'cheap@example.com', 'max_price' => 1000000]);
        Subscriber::create(['email' => 'gone@example.com', 'unsubscribed_at' => now()]);

        $this->motor(['name' => 'Honda 1', 'notify_subscribers_at' => now()->subMinute()]);
        $this->motor(['name' => 'Yamaha 2', 'brand_id' => $this->brandB, 'price' => 900000, 'notify_subscribers_at' => now()->subMinute()]);
        $this->motor(['name' => 'Jövőbeli', 'notify_subscribers_at' => now()->addHour()]); // ещё рано
        $this->motor(['name' => 'Nem kell']); // без галочки

        $this->artisan('newsletter:send')->assertSuccessful();

        Mail::assertQueued(NewMotorsMail::class, 3);
        Mail::assertQueued(NewMotorsMail::class, fn ($m) => $m->hasTo($all->email) && $m->motors->pluck('name')->sort()->values()->all() === ['Honda 1', 'Yamaha 2']);
        Mail::assertQueued(NewMotorsMail::class, fn ($m) => $m->hasTo($yamahaOnly->email) && $m->motors->pluck('name')->all() === ['Yamaha 2']);
        Mail::assertQueued(NewMotorsMail::class, fn ($m) => $m->hasTo($cheap->email) && $m->motors->pluck('name')->all() === ['Yamaha 2']);
        Mail::assertNotQueued(NewMotorsMail::class, fn ($m) => $m->hasTo('gone@example.com'));

        $this->assertSame(2, Motor::whereNotNull('subscribers_notified_at')->count());

        // повторный запуск ничего не шлёт
        $this->artisan('newsletter:send');
        Mail::assertQueued(NewMotorsMail::class, 3);
    }

    public function test_price_drop_is_sent_after_delay_and_only_once(): void
    {
        $motor = $this->motor(['price' => 1000000]);
        $subscriber = Subscriber::create(['email' => 'watch@example.com', 'wants_new_motors' => false]);
        $watch = MotorWatch::create(['subscriber_id' => $subscriber->id, 'motor_id' => $motor->id, 'reference_price' => 1000000]);

        // цену только что поменяли — ждём (защита от опечаток)
        $motor->update(['price' => 900000]);
        $this->artisan('newsletter:send');
        Mail::assertNothingQueued();

        Motor::whereKey($motor->id)->update(['updated_at' => now()->subHour()]);
        $this->artisan('newsletter:send');

        Mail::assertQueued(PriceDropMail::class, fn ($m) => $m->hasTo('watch@example.com') && $m->oldPrice === 1000000);
        $this->assertSame(900000, (int) $watch->fresh()->reference_price);

        $this->artisan('newsletter:send');
        Mail::assertQueued(PriceDropMail::class, 1);
    }

    public function test_tiny_price_change_or_increase_is_ignored(): void
    {
        $motor = $this->motor(['price' => 1000000]);
        $subscriber = Subscriber::create(['email' => 'watch@example.com']);
        MotorWatch::create(['subscriber_id' => $subscriber->id, 'motor_id' => $motor->id, 'reference_price' => 1000000]);

        Motor::whereKey($motor->id)->update(['price' => 995000, 'updated_at' => now()->subHour()]); // −0,5%
        $this->artisan('newsletter:send');

        Motor::whereKey($motor->id)->update(['price' => 1100000, 'updated_at' => now()->subHour()]);
        $this->artisan('newsletter:send');

        Mail::assertNotQueued(PriceDropMail::class);
    }

    public function test_sold_motor_notifies_watchers_and_closes_watch(): void
    {
        $motor = $this->motor();
        $this->motor(['name' => 'Hasonló']);
        $subscriber = Subscriber::create(['email' => 'watch@example.com']);
        MotorWatch::create(['subscriber_id' => $subscriber->id, 'motor_id' => $motor->id, 'reference_price' => 2000000]);

        $motor->delete();
        $this->artisan('newsletter:send');
        Mail::assertNothingQueued(); // ждём час: вдруг удалили по ошибке

        Motor::withTrashed()->whereKey($motor->id)->update(['deleted_at' => now()->subHours(2)]);
        $this->artisan('newsletter:send');

        Mail::assertQueued(MotorSoldMail::class, fn ($m) => $m->hasTo('watch@example.com') && $m->suggestions->pluck('name')->contains('Hasonló'));
        $this->assertSame(0, MotorWatch::count());
        $this->assertSame(1, NewsletterLog::where('type', NewsletterLog::TYPE_SOLD)->count());
    }

    public function test_unsubscribe_link_needs_confirmation_but_one_click_header_works_directly(): void
    {
        $motor = $this->motor();
        $subscriber = Subscriber::create(['email' => 'a@example.com']);
        MotorWatch::create(['subscriber_id' => $subscriber->id, 'motor_id' => $motor->id, 'reference_price' => 1]);

        // GET (переход по ссылке, в т.ч. сканером почты) не отписывает
        $this->get(route('newsletter.unsubscribe', $subscriber->token))->assertOk()->assertSee('Leiratkozom');
        $this->assertTrue($subscriber->fresh()->isActive());

        $this->post(route('newsletter.unsubscribe.confirm', $subscriber->token))->assertOk()->assertSee('Sikeres leiratkozás');
        $this->assertFalse($subscriber->fresh()->isActive());
        $this->assertSame(0, MotorWatch::count());

        // RFC 8058: POST без CSRF
        $other = Subscriber::create(['email' => 'b@example.com']);
        $this->withMiddleware()->post(route('newsletter.unsubscribe.oneclick', $other->token), ['List-Unsubscribe' => 'One-Click'])->assertOk();
        $this->assertFalse($other->fresh()->isActive());
    }

    public function test_preferences_update_and_gdpr_delete(): void
    {
        $subscriber = Subscriber::create(['email' => 'a@example.com']);

        $this->put(route('newsletter.preferences.update', $subscriber->token), [
            'wants_new_motors' => '1',
            'brand_ids' => [$this->brandB],
            'max_price' => 1500000,
        ])->assertRedirect(route('newsletter.preferences', $subscriber->token));

        $subscriber->refresh();
        $this->assertSame([$this->brandB], $subscriber->brand_ids);
        $this->assertSame(1500000, $subscriber->max_price);

        $this->get(route('newsletter.preferences', 'nincs-ilyen'))->assertOk()->assertSee('nem található');

        $this->delete(route('newsletter.destroy', $subscriber->token))->assertOk();
        $this->assertSame(0, Subscriber::count());
    }

    public function test_email_contains_unsubscribe_link_and_list_unsubscribe_headers(): void
    {
        $motor = $this->motor();
        $subscriber = Subscriber::create(['email' => 'a@example.com']);

        $mail = new NewMotorsMail($subscriber, collect([$motor]));
        $html = $mail->render();

        $this->assertStringContainsString($subscriber->unsubscribeUrl(), $html);
        $this->assertStringContainsString($subscriber->preferencesUrl(), $html);
        $this->assertStringContainsString('Részletek', $html);
        $this->assertStringContainsString('utm_source=newsletter', $html);

        $headers = $mail->headers()->text;
        $this->assertStringContainsString($subscriber->oneClickUnsubscribeUrl(), $headers['List-Unsubscribe']);
        $this->assertSame('List-Unsubscribe=One-Click', $headers['List-Unsubscribe-Post']);
    }
}
