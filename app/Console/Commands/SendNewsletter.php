<?php

namespace App\Console\Commands;

use App\Mail\Newsletter\MotorSoldMail;
use App\Mail\Newsletter\NewMotorsMail;
use App\Mail\Newsletter\PriceDropMail;
use App\Models\Motor;
use App\Models\MotorWatch;
use App\Models\NewsletterLog;
use App\Models\Subscriber;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Рассылка. Запускается планировщиком каждые 5 минут (app/Console/Kernel.php).
 * Сама письма не отправляет, а ставит их в очередь; отправляет queue:work.
 *
 * 1. Új motor: мотоциклы с галочкой «értesítés», у которых прошла задержка.
 *    Все такие мотоциклы за один запуск уходят одному подписчику ОДНИМ письмом (1 мотоцикл — крупно, несколько — подборкой).
 * 2. Árcsökkenés: цена мотоцикла стала ниже той, что видел подписчик.
 * 3. Eladva: мотоцикл, за которым следили, ушёл в архив.
 * 4. Чистка: отписавшиеся старше N дней удаляются.
 */
class SendNewsletter extends Command
{
    protected $signature = 'newsletter:send';

    protected $description = 'Értesítők kiküldése: új motorok, árcsökkenés, eladott motorok';

    /** Через сколько минут после переноса в архив сообщать «eladva» (на случай ошибочного удаления). */
    private const SOLD_DELAY_MINUTES = 60;

    public function handle(): int
    {
        $new = $this->sendNewMotors();
        $drops = $this->sendPriceDrops();
        $sold = $this->sendSold();
        $purged = $this->purgeUnsubscribed();

        $this->info("Új motor levél: {$new}, árcsökkenés: {$drops}, eladva: {$sold}, törölt leiratkozott: {$purged}");

        return self::SUCCESS;
    }

    private function sendNewMotors(): int
    {
        $motors = Motor::query()
            ->whereNotNull('notify_subscribers_at')
            ->where('notify_subscribers_at', '<=', now())
            ->whereNull('subscribers_notified_at')
            ->get();

        if ($motors->isEmpty()) {
            return 0;
        }

        // сначала отмечаем, потом рассылаем: если команда упадёт посередине, повторно всем не уйдёт
        Motor::whereIn('id', $motors->pluck('id'))->update(['subscribers_notified_at' => now()]);

        $sent = 0;

        Subscriber::active()->where('wants_new_motors', true)->chunkById(200, function ($subscribers) use ($motors, &$sent) {
            $alreadySent = NewsletterLog::query()
                ->where('type', NewsletterLog::TYPE_NEW_MOTOR)
                ->whereIn('subscriber_id', $subscribers->pluck('id'))
                ->whereIn('motor_id', $motors->pluck('id'))
                ->get(['subscriber_id', 'motor_id'])
                ->groupBy('subscriber_id');

            foreach ($subscribers as $subscriber) {
                $skip = $alreadySent->get($subscriber->id, collect())->pluck('motor_id')->all();

                $matching = $motors
                    ->reject(fn (Motor $motor) => in_array($motor->id, $skip))
                    ->filter(fn (Motor $motor) => $subscriber->matches($motor))
                    ->sortByDesc('id')
                    ->values();

                if ($matching->isEmpty()) {
                    continue;
                }

                if ($this->queueMail($subscriber, new NewMotorsMail($subscriber, $matching))) {
                    foreach ($matching as $motor) {
                        $this->log($subscriber, $motor, NewsletterLog::TYPE_NEW_MOTOR);
                    }
                    $sent++;
                }
            }
        });

        return $sent;
    }

    private function sendPriceDrops(): int
    {
        $factor = 1 - config('newsletter.price_drop_min_percent') / 100;
        $stableSince = now()->subMinutes(config('newsletter.price_drop_delay_minutes'));
        $cooldownSince = now()->subHours(config('newsletter.price_drop_cooldown_hours'));

        $watches = MotorWatch::query()
            ->join('motors', 'motors.id', '=', 'motor_watches.motor_id')
            ->join('subscribers', 'subscribers.id', '=', 'motor_watches.subscriber_id')
            ->whereNull('motors.deleted_at')
            ->whereNull('subscribers.unsubscribed_at')
            ->whereRaw('motors.price <= motor_watches.reference_price * ?', [$factor])
            ->where('motors.updated_at', '<=', $stableSince)
            ->where(fn ($q) => $q->whereNull('motor_watches.last_notified_at')->orWhere('motor_watches.last_notified_at', '<=', $cooldownSince))
            ->select('motor_watches.*')
            ->with(['motor', 'subscriber'])
            ->get();

        $sent = 0;

        foreach ($watches as $watch) {
            $oldPrice = (int) $watch->reference_price;
            $newPrice = (int) $watch->motor->price;

            if ($this->queueMail($watch->subscriber, new PriceDropMail($watch->subscriber, $watch->motor, $oldPrice))) {
                // дальше сравниваем с новой ценой: следующее письмо — только при следующем снижении
                $watch->update(['reference_price' => $newPrice, 'last_notified_at' => now()]);
                $this->log($watch->subscriber, $watch->motor, NewsletterLog::TYPE_PRICE_DROP);
                $sent++;
            }
        }

        return $sent;
    }

    private function sendSold(): int
    {
        $watches = MotorWatch::query()
            ->join('motors', 'motors.id', '=', 'motor_watches.motor_id')
            ->join('subscribers', 'subscribers.id', '=', 'motor_watches.subscriber_id')
            ->whereNotNull('motors.deleted_at')
            ->where('motors.deleted_at', '<=', now()->subMinutes(self::SOLD_DELAY_MINUTES))
            ->whereNull('subscribers.unsubscribed_at')
            ->select('motor_watches.*')
            ->with(['motor', 'subscriber'])
            ->get();

        $sent = 0;
        $suggestions = [];

        foreach ($watches as $watch) {
            $motor = $watch->motor;
            $suggestions[$motor->id] ??= Motor::suggestionsFor($motor, 3);

            if ($this->queueMail($watch->subscriber, new MotorSoldMail($watch->subscriber, $motor, $suggestions[$motor->id]))) {
                $this->log($watch->subscriber, $motor, NewsletterLog::TYPE_SOLD);
                $watch->delete();
                $sent++;
            }
        }

        return $sent;
    }

    private function purgeUnsubscribed(): int
    {
        return Subscriber::query()
            ->whereNotNull('unsubscribed_at')
            ->where('unsubscribed_at', '<=', now()->subDays(config('newsletter.purge_unsubscribed_after_days')))
            ->delete();
    }

    private function queueMail(Subscriber $subscriber, $mailable): bool
    {
        try {
            Mail::to($subscriber->email)->queue($mailable);

            return true;
        } catch (\Throwable $e) {
            Log::error('Newsletter: nem sikerült sorba állítani a levelet ' . $subscriber->email . ' részére: ' . $e->getMessage());

            return false;
        }
    }

    private function log(Subscriber $subscriber, Motor $motor, string $type): void
    {
        NewsletterLog::create([
            'subscriber_id' => $subscriber->id,
            'motor_id' => $motor->id,
            'type' => $type,
        ]);
    }
}
