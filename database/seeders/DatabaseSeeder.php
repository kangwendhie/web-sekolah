<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Data inti + konten contoh.
     * Untuk instalasi bersih tanpa contoh: php artisan db:seed --class=EssentialSeeder
     */
    public function run(): void
    {
        $this->call([
            EssentialSeeder::class,
            DemoContentSeeder::class,
        ]);
    }
}
