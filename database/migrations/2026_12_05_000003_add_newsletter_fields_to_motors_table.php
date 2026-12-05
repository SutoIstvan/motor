<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('motors', function (Blueprint $table) {
            // когда разослать «új motor» (галочка в админке + задержка, чтобы успеть поправить фото/текст)
            $table->timestamp('notify_subscribers_at')->nullable()->index();
            // когда рассылка о нём уже ушла — повторно не отправляется
            $table->timestamp('subscribers_notified_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('motors', function (Blueprint $table) {
            $table->dropIndex(['notify_subscribers_at']);
            $table->dropColumn(['notify_subscribers_at', 'subscribers_notified_at']);
        });
    }
};
