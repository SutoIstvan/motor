<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Adatkezelési tájékoztató — редактируется в админке (Oldalak szerkesztése → Adatvédelem)
        Schema::create('gdprs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('content');
            $table->timestamps();
        });

        DB::table('gdprs')->insert([
            'id' => 1,
            'title' => 'Adatkezelési tájékoztató',
            'content' => file_get_contents(database_path('data/gdpr_default.html')),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('gdprs');
    }
};
