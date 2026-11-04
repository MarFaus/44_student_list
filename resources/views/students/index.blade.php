@extends('layouts.app')

@section('title', 'Список студентов')

@section('content')
    <div class="page-head">
        <div class="page-head__text">
            <p class="eyebrow">Учебный отдел</p>
            <h1>Студенты</h1>
            <p class="lead">Поиск по ФИО, группе и специальности, сортировка по колонкам и постраничный вывод.</p>
        </div>
        <a class="button button--primary" href="{{ route('students.create') }}">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Добавить студента
        </a>
    </div>

    <section class="stats" aria-label="Сводка по студентам">
        <article class="stat">
            <p class="stat__label">Всего студентов</p>
            <p class="stat__value">{{ $stats['total'] }}</p>
        </article>
        <article class="stat">
            <p class="stat__label">Групп</p>
            <p class="stat__value">{{ $stats['groups'] }}</p>
        </article>
        <article class="stat">
            <p class="stat__label">Специальностей</p>
            <p class="stat__value">{{ $stats['specialties'] }}</p>
        </article>
    </section>

    <form class="toolbar" method="GET" action="{{ route('students.index') }}" role="search">
        <div class="search">
            <svg class="search__icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"/>
                <path d="m20 20-3.5-3.5"/>
            </svg>
            <label class="visually-hidden" for="q">Поиск студентов</label>
            <input id="q" name="q" type="search" value="{{ $search }}"
                   placeholder="ФИО, группа или специальность" autocomplete="off">
        </div>

        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="direction" value="{{ $direction }}">

        <button class="button button--secondary" type="submit">Найти</button>

        @if ($search !== '')
            <a class="button button--ghost" href="{{ route('students.index') }}">Сбросить</a>
        @endif
    </form>

    <div class="card">
        @if ($students->isEmpty())
            <div class="empty">
                <span class="empty__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M17 11h6M20 8v6"/>
                    </svg>
                </span>

                @if ($stats['total'] === 0)
                    <h2 class="empty__title">Пока нет ни одного студента</h2>
                    <p class="empty__text">Добавьте первую запись — она сразу появится в списке и в сводке.</p>
                    <a class="button button--primary" href="{{ route('students.create') }}">Добавить студента</a>
                @else
                    <h2 class="empty__title">Ничего не найдено</h2>
                    <p class="empty__text">По запросу «{{ $search }}» нет совпадений. Попробуйте другое написание или сбросьте фильтр.</p>
                    <a class="button button--secondary" href="{{ route('students.index') }}">Сбросить поиск</a>
                @endif
            </div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <caption class="visually-hidden">Список студентов</caption>
                    <thead>
                        <tr>
                            <th scope="col" aria-sort="{{ $sort === 'full_name' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' }}">
                                <a class="sort-link {{ $sort === 'full_name' ? 'is-active' : '' }}"
                                   href="{{ route('students.index', array_filter(['q' => $search, 'sort' => 'full_name', 'direction' => $sort === 'full_name' && $direction === 'asc' ? 'desc' : 'asc'])) }}">
                                    ФИО
                                    <span class="sort-link__arrow" aria-hidden="true">{{ $sort === 'full_name' ? ($direction === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                </a>
                            </th>
                            <th scope="col" aria-sort="{{ $sort === 'group_name' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' }}">
                                <a class="sort-link {{ $sort === 'group_name' ? 'is-active' : '' }}"
                                   href="{{ route('students.index', array_filter(['q' => $search, 'sort' => 'group_name', 'direction' => $sort === 'group_name' && $direction === 'asc' ? 'desc' : 'asc'])) }}">
                                    Группа
                                    <span class="sort-link__arrow" aria-hidden="true">{{ $sort === 'group_name' ? ($direction === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                </a>
                            </th>
                            <th scope="col" aria-sort="{{ $sort === 'specialty' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' }}">
                                <a class="sort-link {{ $sort === 'specialty' ? 'is-active' : '' }}"
                                   href="{{ route('students.index', array_filter(['q' => $search, 'sort' => 'specialty', 'direction' => $sort === 'specialty' && $direction === 'asc' ? 'desc' : 'asc'])) }}">
                                    Специальность
                                    <span class="sort-link__arrow" aria-hidden="true">{{ $sort === 'specialty' ? ($direction === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                </a>
                            </th>
                            <th scope="col" class="table__course" aria-sort="{{ $sort === 'course' ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' }}">
                                <a class="sort-link {{ $sort === 'course' ? 'is-active' : '' }}"
                                   href="{{ route('students.index', array_filter(['q' => $search, 'sort' => 'course', 'direction' => $sort === 'course' && $direction === 'asc' ? 'desc' : 'asc'])) }}">
                                    Курс
                                    <span class="sort-link__arrow" aria-hidden="true">{{ $sort === 'course' ? ($direction === 'asc' ? '↑' : '↓') : '↕' }}</span>
                                </a>
                            </th>
                            <th scope="col">Email</th>
                            <th scope="col"><span class="visually-hidden">Действия</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td data-label="ФИО">
                                    <span class="student-name">{{ $student->full_name }}</span>
                                </td>
                                <td data-label="Группа">
                                    <span class="chip">{{ $student->group_name }}</span>
                                </td>
                                <td data-label="Специальность">{{ $student->specialty }}</td>
                                <td data-label="Курс" class="table__course">
                                    <span class="course-badge">{{ $student->course }} курс</span>
                                </td>
                                <td data-label="Email">
                                    <a class="link" href="mailto:{{ $student->email }}">{{ $student->email }}</a>
                                </td>
                                <td class="table__actions">
                                    <form method="POST"
                                          action="{{ route('students.destroy', $student) }}"
                                          data-confirm="Удалить студента «{{ $student->full_name }}»? Действие нельзя отменить.">
                                        @csrf
                                        @method('DELETE')
                                        <button class="icon-button" type="submit"
                                                aria-label="Удалить студента {{ $student->full_name }}"
                                                title="Удалить">
                                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/>
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <p class="muted">Показано {{ $students->firstItem() }}–{{ $students->lastItem() }} из {{ $students->total() }}</p>
                {{ $students->links('vendor.pagination.students') }}
            </div>
        @endif
    </div>
@endsection
