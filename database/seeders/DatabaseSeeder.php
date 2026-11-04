<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Наполняет базу демонстрационными данными.
     */
    public function run(): void
    {
        $this->call(StudentSeeder::class);
    }
}
