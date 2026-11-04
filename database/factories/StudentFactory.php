<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Реалистичные данные для демонстрационного списка.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Пол выбирается один раз, иначе фамилия, имя и отчество
        // могут получиться разного рода.
        $gender = fake()->randomElement(['male', 'female']);

        return [
            'full_name' => implode(' ', [
                fake()->lastName($gender),
                fake()->firstName($gender),
                fake()->middleName($gender),
            ]),
            'group_name' => 'ИС-'.fake()->numberBetween(11, 24),
            'specialty' => fake()->randomElement([
                'Программное обеспечение',
                'Информационные системы',
                'Веб-разработка',
                'Сетевое администрирование',
            ]),
            'course' => fake()->numberBetween(1, 4),
            'email' => fake()->unique()->safeEmail(),
        ];
    }

    /**
     * Студент первого курса.
     */
    public function firstCourse(): static
    {
        return $this->state(fn (): array => ['course' => 1]);
    }
}
