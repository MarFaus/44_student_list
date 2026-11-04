<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

/**
 * Демонстрационные студенты для ручной проверки интерфейса.
 */
class StudentSeeder extends Seeder
{
    /**
     * Заполняет таблицу один раз: повторный запуск не создаёт дубли.
     */
    public function run(): void
    {
        if (Student::query()->exists()) {
            return;
        }

        Student::factory()->count(24)->create();
    }
}
