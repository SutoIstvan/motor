<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            // секретный ключ для ссылок «отписаться» и «настройки» в письмах (без логина)
            $table->string('token', 64)->unique();

            // рассылка о новых мотоциклах; false — человек только следит за ценой конкретных мотоциклов
            $table->boolean('wants_new_motors')->default(true);
            // фильтры «сохранённого поиска»; null = все
            $table->json('brand_ids')->nullable();
            $table->json('category_ids')->nullable();
            $table->unsignedInteger('max_price')->nullable();

            // откуда подписался: home / footer / motor / catalog
            $table->string('source', 20)->nullable();

            // доказательство согласия (GDPR, ст. 7(1))
            $table->timestamp('consent_at')->nullable();
            $table->string('consent_ip', 45)->nullable();

            $table->timestamp('unsubscribed_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscribers');
    }
};
