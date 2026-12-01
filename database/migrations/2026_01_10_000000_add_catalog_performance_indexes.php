<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Индексы для страницы каталога /motors.
 * Только добавляет индексы, данные не меняет. Откат удаляет те же индексы.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('motors', function (Blueprint $table) {
            // сортировка каталога (deleted_at — из-за SoftDeletes он есть в каждом запросе)
            $table->index(['deleted_at', 'updated_at'], 'motors_deleted_updated_index');
            $table->index('price', 'motors_price_index');
            $table->index('year', 'motors_year_index');
            $table->index('cylinders_cm3', 'motors_cylinders_cm3_index');
            $table->index(['top', 'created_at'], 'motors_top_created_index');
        });

        Schema::table('images', function (Blueprint $table) {
            $table->index(['motor_id', 'position'], 'images_motor_position_index');
        });

        // учёт посещений: поиск визита за сегодня по объекту
        Schema::table('laravisits', function (Blueprint $table) {
            $table->index(['visitable_type', 'visitable_id', 'created_at'], 'laravisits_visitable_created_index');
        });
    }

    public function down(): void
    {
        Schema::table('motors', function (Blueprint $table) {
            $table->dropIndex('motors_deleted_updated_index');
            $table->dropIndex('motors_price_index');
            $table->dropIndex('motors_year_index');
            $table->dropIndex('motors_cylinders_cm3_index');
            $table->dropIndex('motors_top_created_index');
        });

        Schema::table('images', function (Blueprint $table) {
            $table->dropIndex('images_motor_position_index');
        });

        Schema::table('laravisits', function (Blueprint $table) {
            $table->dropIndex('laravisits_visitable_created_index');
        });
    }
};
