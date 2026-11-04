<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Просмотр, добавление и удаление студентов.
 */
class StudentController extends Controller
{
    /**
     * Колонки, по которым разрешена сортировка.
     * Белый список защищает от подстановки произвольного SQL-выражения в orderBy.
     *
     * @var list<string>
     */
    private const SORTABLE = ['full_name', 'group_name', 'specialty', 'course', 'created_at'];

    /**
     * Количество записей на странице.
     */
    private const PER_PAGE = 10;

    /**
     * Показывает список студентов с поиском, сортировкой и пагинацией.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $sort = (string) $request->query('sort', 'full_name');
        if (! in_array($sort, self::SORTABLE, true)) {
            $sort = 'full_name';
        }

        $direction = $request->query('direction') === 'desc' ? 'desc' : 'asc';

        $students = Student::query()
            ->search($search)
            ->orderBy($sort, $direction)
            ->orderBy('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'search' => $search,
            'sort' => $sort,
            'direction' => $direction,
            'stats' => $this->stats(),
        ]);
    }

    /**
     * Показывает форму добавления студента.
     */
    public function create(): View
    {
        return view('students.create');
    }

    /**
     * Сохраняет студента и возвращает на список.
     */
    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $student = Student::create($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', "Студент «{$student->full_name}» добавлен в список.");
    }

    /**
     * Удаляет студента.
     */
    public function destroy(Student $student): RedirectResponse
    {
        $fullName = $student->full_name;
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', "Студент «{$fullName}» удалён из списка.");
    }

    /**
     * Сводка для карточек над таблицей.
     *
     * @return array{total: int, groups: int, specialties: int}
     */
    private function stats(): array
    {
        return [
            'total' => Student::query()->count(),
            'groups' => Student::query()->distinct()->count('group_name'),
            'specialties' => Student::query()->distinct()->count('specialty'),
        ];
    }
}
