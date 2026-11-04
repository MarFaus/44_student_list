<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Студент учебного отдела.
 *
 * @property int $id
 * @property string $full_name
 * @property string $group_name
 * @property string $specialty
 * @property int $course
 * @property string $email
 */
class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    /**
     * Поля, разрешённые к массовому заполнению.
     *
     * @var list<string>
     */
    protected $fillable = [
        'full_name',
        'group_name',
        'specialty',
        'course',
        'email',
    ];

    /**
     * Приводит данные к ожидаемым типам при чтении из базы.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'course' => 'integer',
        ];
    }

    /**
     * Фильтрует студентов по ФИО, группе или специальности.
     *
     * Поиск регистронезависим на MySQL за счёт utf8mb4_unicode_ci.
     * В SQLite LIKE не умеет понижать регистр кириллицы, поэтому в тестах
     * используется точное совпадение регистра.
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $like = '%'.$term.'%';

        return $query->where(function (Builder $query) use ($like): void {
            $query->where('full_name', 'like', $like)
                ->orWhere('group_name', 'like', $like)
                ->orWhere('specialty', 'like', $like);
        });
    }
}
