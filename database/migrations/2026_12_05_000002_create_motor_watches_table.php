<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // «Árfigyelés»: подписчик следит за ценой конкретного мотоцикла
        Schema::create('motor_watches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscriber_id')->constrained()->cascadeOnDelete();
            $table->foreignId('motor_id')->constrained()->cascadeOnDelete();
            // цена, с которой сравниваем: на момент подписки, после письма — цена из последнего письма
            $table->decimal('reference_price', 10, 0);
            $table->timestamp('last_notified_at')->nullable();
            $table->timestamps();

            $table->unique(['subscriber_id', 'motor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motor_watches');
    }
};
