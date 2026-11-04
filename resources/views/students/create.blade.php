@extends('layouts.app')

@section('title', 'Новый студент')

@section('content')
    <nav class="breadcrumbs" aria-label="Хлебные крошки">
        <a href="{{ route('students.index') }}">Студенты</a>
        <span class="breadcrumbs__sep" aria-hidden="true">/</span>
        <span aria-current="page">Новый студент</span>
    </nav>

    <div class="page-head page-head--compact">
        <div class="page-head__text">
            <p class="eyebrow">Новая запись</p>
            <h1>Добавить студента</h1>
            <p class="lead">Заполните пять полей. Все они обязательны — после сохранения вы вернётесь к списку.</p>
        </div>
    </div>

    <div class="form-layout">
        <form class="card form" method="POST" action="{{ route('students.store') }}" novalidate>
            @csrf

            @if ($errors->any())
                <div class="alert alert--error" role="alert">
                    <p class="alert__title">Проверьте заполнение формы</p>
                    <ul class="alert__list">
                        @foreach ($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="form__group" aria-labelledby="personal-title">
                <h2 class="form__legend" id="personal-title">Личные данные</h2>

                <div class="field {{ $errors->has('full_name') ? 'field--invalid' : '' }}">
                    <label for="full_name">ФИО <span class="req" aria-hidden="true">*</span></label>
                    <input id="full_name" name="full_name" type="text"
                           value="{{ old('full_name') }}"
                           placeholder="Алия Иванова"
                           maxlength="120" required autocomplete="name"
                           @if ($errors->has('full_name')) aria-invalid="true" aria-describedby="full_name-error" @endif>
                    @error('full_name')
                        <p class="field__error" id="full_name-error">{{ $message }}</p>
                    @else
                        <p class="field__hint">От 2 до 120 символов, как в документах.</p>
                    @enderror
                </div>

                <div class="form__row">
                    <div class="field {{ $errors->has('group_name') ? 'field--invalid' : '' }}">
                        <label for="group_name">Группа <span class="req" aria-hidden="true">*</span></label>
                        <input id="group_name" name="group_name" type="text"
                               value="{{ old('group_name') }}"
                               placeholder="ИС-21"
                               maxlength="30" required
                               @if ($errors->has('group_name')) aria-invalid="true" aria-describedby="group_name-error" @endif>
                        @error('group_name')
                            <p class="field__error" id="group_name-error">{{ $message }}</p>
                        @else
                            <p class="field__hint">Не больше 30 символов.</p>
                        @enderror
                    </div>

                    <div class="field {{ $errors->has('course') ? 'field--invalid' : '' }}">
                        <label for="course">Курс <span class="req" aria-hidden="true">*</span></label>
                        <select id="course" name="course" required
                                @if ($errors->has('course')) aria-invalid="true" aria-describedby="course-error" @endif>
                            <option value="" disabled {{ old('course') ? '' : 'selected' }}>Выберите курс</option>
                            @foreach (range(1, 4) as $course)
                                <option value="{{ $course }}" @selected((string) old('course') === (string) $course)>
                                    {{ $course }} курс
                                </option>
                            @endforeach
                        </select>
                        @error('course')
                            <p class="field__error" id="course-error">{{ $message }}</p>
                        @else
                            <p class="field__hint">С 1 по 4.</p>
                        @enderror
                    </div>
                </div>

                <div class="field {{ $errors->has('specialty') ? 'field--invalid' : '' }}">
                    <label for="specialty">Специальность <span class="req" aria-hidden="true">*</span></label>
                    <input id="specialty" name="specialty" type="text"
                           value="{{ old('specialty') }}"
                           placeholder="Программное обеспечение"
                           maxlength="120" required
                           @if ($errors->has('specialty')) aria-invalid="true" aria-describedby="specialty-error" @endif>
                    @error('specialty')
                        <p class="field__error" id="specialty-error">{{ $message }}</p>
                    @else
                        <p class="field__hint">Например, «Информационные системы».</p>
                    @enderror
                </div>
            </section>

            <section class="form__group" aria-labelledby="contacts-title">
                <h2 class="form__legend" id="contacts-title">Контакты</h2>

                <div class="field {{ $errors->has('email') ? 'field--invalid' : '' }}">
                    <label for="email">Email <span class="req" aria-hidden="true">*</span></label>
                    <input id="email" name="email" type="email"
                           value="{{ old('email') }}"
                           placeholder="aliya@example.com"
                           maxlength="190" required autocomplete="email" spellcheck="false"
                           @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif>
                    @error('email')
                        <p class="field__error" id="email-error">{{ $message }}</p>
                    @else
                        <p class="field__hint">Используется как уникальный идентификатор студента.</p>
                    @enderror
                </div>
            </section>

            <div class="form__actions">
                <button class="button button--primary" type="submit">Сохранить студента</button>
                <a class="button button--ghost" href="{{ route('students.index') }}">Отмена</a>
            </div>
        </form>

        <aside class="card hints" aria-labelledby="hints-title">
            <h2 class="hints__title" id="hints-title">Правила заполнения</h2>
            <ul class="hints__list">
                <li><strong>ФИО</strong> — 2–120 символов.</li>
                <li><strong>Группа</strong> — до 30 символов, ровно 30 допустимо.</li>
                <li><strong>Специальность</strong> — 2–120 символов.</li>
                <li><strong>Курс</strong> — целое число от 1 до 4.</li>
                <li><strong>Email</strong> — корректный адрес, уникальный в списке.</li>
            </ul>
            <p class="hints__note">Если поле заполнено неверно, запись не создаётся: форма вернётся с подсветкой ошибок и сохранёнными значениями.</p>
        </aside>
    </div>
@endsection
