<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Функциональные тесты создания, просмотра и удаления студентов.
 *
 * Каждый тест соответствует тест-кейсу из docs/README.md (TC-01…TC-11).
 */
class StudentFeatureTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Корректный набор данных; отдельные тесты меняют одно поле.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Алия Иванова',
            'group_name' => 'ИС-21',
            'specialty' => 'Программное обеспечение',
            'course' => 2,
            'email' => 'aliya@example.com',
        ], $overrides);
    }

    /**
     * TC-01: корректный запрос создаёт студента и возвращает на список.
     */
    public function test_student_can_be_created(): void
    {
        $response = $this->post('/students', $this->validPayload());

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('students', $this->validPayload());
    }

    /**
     * TC-02: без ФИО запись не создаётся.
     */
    public function test_full_name_is_required(): void
    {
        $payload = $this->validPayload();
        unset($payload['full_name']);

        $response = $this->post('/students', $payload);

        $response->assertSessionHasErrors(['full_name']);
        $this->assertDatabaseCount('students', 0);
    }

    /**
     * TC-03: без группы запись не создаётся.
     */
    public function test_group_name_is_required(): void
    {
        $payload = $this->validPayload();
        unset($payload['group_name']);

        $response = $this->post('/students', $payload);

        $response->assertSessionHasErrors(['group_name']);
        $this->assertDatabaseCount('students', 0);
    }

    /**
     * TC-04: без специальности запись не создаётся.
     */
    public function test_specialty_is_required(): void
    {
        $payload = $this->validPayload();
        unset($payload['specialty']);

        $response = $this->post('/students', $payload);

        $response->assertSessionHasErrors(['specialty']);
        $this->assertDatabaseCount('students', 0);
    }

    /**
     * TC-05: курс вне диапазона 1–4 отклоняется.
     */
    public function test_course_must_be_between_one_and_four(): void
    {
        $response = $this->post('/students', $this->validPayload(['course' => 5]));

        $response->assertSessionHasErrors(['course']);
        $this->assertDatabaseCount('students', 0);
    }

    /**
     * TC-06: email должен быть корректным адресом.
     */
    public function test_email_must_be_valid(): void
    {
        $response = $this->post('/students', $this->validPayload(['email' => 'invalid-email']));

        $response->assertSessionHasErrors(['email']);
        $this->assertDatabaseCount('students', 0);
    }

    /**
     * TC-07: email уникален, повторная запись не создаётся.
     */
    public function test_email_must_be_unique(): void
    {
        Student::create($this->validPayload());

        $response = $this->post('/students', $this->validPayload([
            'full_name' => 'Мария Петрова',
            'group_name' => 'ИС-22',
        ]));

        $response->assertSessionHasErrors(['email']);
        $this->assertDatabaseCount('students', 1);
    }

    /**
     * TC-08: созданный студент виден в списке.
     */
    public function test_student_appears_in_list(): void
    {
        Student::create($this->validPayload());

        $response = $this->get('/students');

        $response->assertStatus(200);
        $response->assertSee('Алия Иванова');
        $response->assertSee('ИС-21');
        $response->assertSee('Программное обеспечение');
        $response->assertSee('aliya@example.com');
    }

    /**
     * TC-09: удаление существующего студента.
     */
    public function test_student_can_be_deleted(): void
    {
        $student = Student::create($this->validPayload());

        $response = $this->delete(route('students.destroy', $student));

        $response->assertRedirect(route('students.index'));
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    /**
     * TC-10 (дополнительное задание): группа ровно из 30 символов допустима.
     */
    public function test_group_name_of_exactly_thirty_characters_is_allowed(): void
    {
        $groupName = str_repeat('Г', 30);

        $response = $this->post('/students', $this->validPayload(['group_name' => $groupName]));

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', ['group_name' => $groupName]);
    }

    /**
     * TC-11: группа из 31 символа уже нарушает ограничение.
     */
    public function test_group_name_longer_than_thirty_characters_is_rejected(): void
    {
        $response = $this->post('/students', $this->validPayload([
            'group_name' => str_repeat('Г', 31),
        ]));

        $response->assertSessionHasErrors(['group_name']);
        $this->assertDatabaseCount('students', 0);
    }

    /**
     * Пробелы по краям не должны попадать в базу, email приводится к нижнему регистру.
     */
    public function test_input_is_trimmed_and_email_is_normalized(): void
    {
        $response = $this->post('/students', $this->validPayload([
            'full_name' => '  Алия Иванова  ',
            'email' => '  ALIYA@Example.com ',
        ]));

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('students', [
            'full_name' => 'Алия Иванова',
            'email' => 'aliya@example.com',
        ]);
    }

    /**
     * Форма добавления открывается и содержит поля из требования.
     */
    public function test_create_page_is_available(): void
    {
        $response = $this->get(route('students.create'));

        $response->assertStatus(200);
        $response->assertSee('Добавить студента');
        $response->assertSee('name="full_name"', false);
        $response->assertSee('name="group_name"', false);
        $response->assertSee('name="specialty"', false);
        $response->assertSee('name="course"', false);
        $response->assertSee('name="email"', false);
    }
}
