<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // журнал отправленных писем: защита от дублей и статистика в админке
        Schema::create('newsletter_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscriber_id')->constrained()->cascadeOnDelete();
            // без внешнего ключа: запись остаётся, даже если мотоцикл окончательно удалён
            $table->unsignedBigInteger('motor_id')->nullable()->index();
            $table->string('type', 20); // new_motor / price_drop / sold
            $table->timestamp('created_at')->nullable()->index();

            $table->index(['subscriber_id', 'motor_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('newsletter_logs');
    }
};
