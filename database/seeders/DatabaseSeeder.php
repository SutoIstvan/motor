<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Базовые записи, без которых сайт падает (контроллеры используют Model::find(1), Menu::find(1..7) и т.д.).
 * Сидер идемпотентный: можно запускать повторно, существующие записи не дублируются.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Меню: id жёстко используются в HomeController / RentalsController
        $menus = [
            1 => ['Főoldal', '/'],
            2 => ['Motorok', 'motors'],
            3 => ['Rólunk', 'about'],
            4 => ['Segítség', 'help'],
            5 => ['Felvásárlás', 'buying'],
            6 => ['Kapcsolat', 'contacts'],
            7 => ['Bérlés', 'rentals'],
        ];
        foreach ($menus as $id => [$title, $url]) {
            $this->ensure('menus', $id, [
                'title' => $title,
                'url' => $url,
                'is_visible' => $id !== 7,
            ], $now);
        }

        // Общий счётчик посещений
        $this->ensure('visits', 1, ['name' => 'site'], $now);

        $this->ensure('indices', 1, [
            'name' => 'index',
            'title' => 'Motor',
            'description' => 'Leírás',
            'service_title' => 'Szolgáltatások',
            'service1' => 'Szolgáltatás 1',
            'service2' => 'Szolgáltatás 2',
            'service3' => 'Szolgáltatás 3',
            'service4' => 'Szolgáltatás 4',
            'feedback_title' => 'Vélemények',
            'feedback1_name' => 'Név 1',
            'feedback1' => 'Vélemény 1',
            'feedback2_name' => 'Név 2',
            'feedback2' => 'Vélemény 2',
            'feedback3_name' => 'Név 3',
            'feedback3' => 'Vélemény 3',
            'feedback4_name' => 'Név 4',
            'feedback4' => 'Vélemény 4',
            'about_title' => 'Rólunk',
            'about1' => 'Rólunk 1',
            'about2' => 'Rólunk 2',
        ], $now);

        $this->ensure('abouts', 1, [
            'name' => 'about',
            'title' => 'Rólunk',
            'content1' => '',
            'content2' => '',
            'content3' => '',
        ], $now);

        $this->ensure('contacts', 1, [
            'name' => 'contacts',
            'title' => 'Kapcsolat',
            'email' => 'info@example.com',
            'phone' => '+36 00 000 0000',
            'address1' => '',
            'address2' => '',
            'content1' => '',
            'content2' => '',
            'content3' => '',
            'content4' => '',
        ], $now);

        $this->ensure('felvasarlas', 1, [
            'name' => 'felvasarlas',
            'title' => 'Felvásárlás',
            'content1' => '',
            'content2' => '',
            'content3' => '',
        ], $now);

        // Курс EUR: ручной курс не задан → используется API, при ошибке API — currency
        $this->ensure('exchange_rates', 1, [
            'currency' => 400,
            'rate' => 400,
            'manual_rate' => null,
            'manual_divider' => 1,
        ], $now);

        // Админ для входа в /admin (только если пользователей ещё нет)
        if (! DB::table('users')->exists()) {
            DB::table('users')->insert([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function ensure(string $table, int $id, array $data, $now): void
    {
        if (DB::table($table)->where('id', $id)->exists()) {
            return;
        }

        DB::table($table)->insert(['id' => $id, 'created_at' => $now, 'updated_at' => $now] + $data);
    }
}
