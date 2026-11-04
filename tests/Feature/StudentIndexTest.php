<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Тесты улучшений списка: поиск, сортировка, пагинация и пустое состояние.
 */
class StudentIndexTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Создаёт студента с заданными ФИО и группой; остальные поля валидны.
     */
    private function makeStudent(string $fullName, string $group = 'ИС-21', int $course = 1): Student
    {
        return Student::create([
            'full_name' => $fullName,
            'group_name' => $group,
            'specialty' => 'Программное обеспечение',
            'course' => $course,
            'email' => mb_strtolower(str_replace(' ', '.', $fullName)).'@example.com',
        ]);
    }

    /**
     * Поиск по группе отсекает студентов из других групп.
     */
    public function test_search_filters_by_group(): void
    {
        $this->makeStudent('Алия Иванова', 'ИС-21');
        $this->makeStudent('Мария Петрова', 'ИС-22');

        $response = $this->get(route('students.index', ['q' => 'ИС-22']));

        $response->assertStatus(200);
        $response->assertSee('Мария Петрова');
        $response->assertDontSee('Алия Иванова');
    }

    /**
     * Поиск по фамилии находит нужную запись.
     */
    public function test_search_filters_by_full_name(): void
    {
        $this->makeStudent('Алия Иванова', 'ИС-21');
        $this->makeStudent('Мария Петрова', 'ИС-22');

        $response = $this->get(route('students.index', ['q' => 'Петрова']));

        $response->assertSee('Мария Петрова');
        $response->assertDontSee('Алия Иванова');
    }

    /**
     * Сортировка по курсу по убыванию меняет порядок строк.
     */
    public function test_sort_by_course_descending(): void
    {
        $this->makeStudent('Студент курса 1', 'ИС-21', 1);
        $this->makeStudent('Студент курса 4', 'ИС-21', 4);

        $response = $this->get(route('students.index', [
            'sort' => 'course',
            'direction' => 'desc',
        ]));

        $response->assertSeeInOrder(['Студент курса 4', 'Студент курса 1']);
    }

    /**
     * Неизвестная колонка сортировки игнорируется, страница не падает.
     */
    public function test_unknown_sort_column_falls_back_to_full_name(): void
    {
        $this->makeStudent('Алия Иванова');

        $response = $this->get(route('students.index', [
            'sort' => 'drop table students',
            'direction' => 'sideways',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Алия Иванова');
    }

    /**
     * На странице не больше 10 записей, остальные уходят на вторую страницу.
     */
    public function test_index_paginates_ten_students_per_page(): void
    {
        foreach (range(1, 12) as $number) {
            $this->makeStudent(sprintf('Студент %02d', $number), 'ИС-21');
        }

        $firstPage = $this->get(route('students.index'));

        $firstPage->assertStatus(200);
        $firstPage->assertSee('Показано 1–10 из 12');
        $firstPage->assertSee('Студент 01');
        $firstPage->assertDontSee('Студент 11');

        $secondPage = $this->get(route('students.index', ['page' => 2]));

        $secondPage->assertSee('Студент 11');
        $secondPage->assertSee('Студент 12');
    }

    /**
     * Без записей показывается отдельное пустое состояние, а не пустая таблица.
     */
    public function test_empty_state_is_shown_for_empty_database(): void
    {
        $response = $this->get(route('students.index'));

        $response->assertStatus(200);
        $response->assertSee('Пока нет ни одного студента');
    }

    /**
     * Поиск без совпадений показывает подсказку и не ломает сводку.
     */
    public function test_empty_search_result_is_shown(): void
    {
        $this->makeStudent('Алия Иванова');

        $response = $this->get(route('students.index', ['q' => 'нет такого']));

        $response->assertStatus(200);
        $response->assertSee('Ничего не найдено');
        $response->assertSee('нет такого');
    }

    /**
     * HTML в ФИО экранируется: шаблон не выполняет пользовательский ввод.
     */
    public function test_student_name_is_escaped(): void
    {
        $this->makeStudent('<script>alert(1)</script>');

        $response = $this->get(route('students.index'));

        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }
}
