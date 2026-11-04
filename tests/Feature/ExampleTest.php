<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Базовые проверки маршрутов приложения.
 */
class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Корень приложения перенаправляет на список студентов.
     */
    public function test_home_page_redirects_to_students_index(): void
    {
        $this->get('/')->assertRedirect('/students');
    }

    /**
     * Страница со списком доступна без авторизации.
     */
    public function test_students_page_is_available(): void
    {
        $this->get('/students')->assertStatus(200);
    }
}
