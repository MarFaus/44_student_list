<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Валидация создания студента.
 *
 * Правила вынесены из контроллера, чтобы их можно было переиспользовать
 * и отдельно покрывать тестами.
 */
class StoreStudentRequest extends FormRequest
{
    /**
     * Создавать студента может любой посетитель учебного раздела.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Убирает лишние пробелы и приводит email к нижнему регистру,
     * чтобы « AлиЯ@Example.com » не создавал дубль.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'full_name' => is_string($this->full_name) ? trim($this->full_name) : $this->full_name,
            'group_name' => is_string($this->group_name) ? trim($this->group_name) : $this->group_name,
            'specialty' => is_string($this->specialty) ? trim($this->specialty) : $this->specialty,
            'email' => is_string($this->email) ? mb_strtolower(trim($this->email)) : $this->email,
        ]);
    }

    /**
     * Правила валидации полей студента.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'group_name' => ['required', 'string', 'min:2', 'max:30'],
            'specialty' => ['required', 'string', 'min:2', 'max:120'],
            'course' => ['required', 'integer', 'between:1,4'],
            'email' => ['required', 'string', 'email', 'max:190', 'unique:students,email'],
        ];
    }

    /**
     * Понятные пользователю тексты ошибок.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Укажите ФИО студента.',
            'full_name.min' => 'ФИО должно содержать минимум 2 символа.',
            'full_name.max' => 'ФИО не должно быть длиннее 120 символов.',
            'group_name.required' => 'Укажите группу.',
            'group_name.min' => 'Название группы должно содержать минимум 2 символа.',
            'group_name.max' => 'Название группы не должно быть длиннее 30 символов.',
            'specialty.required' => 'Укажите специальность.',
            'specialty.min' => 'Специальность должна содержать минимум 2 символа.',
            'specialty.max' => 'Специальность не должна быть длиннее 120 символов.',
            'course.required' => 'Укажите курс.',
            'course.integer' => 'Курс должен быть целым числом.',
            'course.between' => 'Курс должен быть от 1 до 4.',
            'email.required' => 'Укажите email.',
            'email.email' => 'Введите корректный email, например aliya@example.com.',
            'email.max' => 'Email не должен быть длиннее 190 символов.',
            'email.unique' => 'Студент с таким email уже есть в списке.',
        ];
    }

    /**
     * Человекочитаемые названия полей в сообщениях об ошибках.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'full_name' => 'ФИО',
            'group_name' => 'группа',
            'specialty' => 'специальность',
            'course' => 'курс',
            'email' => 'email',
        ];
    }
}
