<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

/*
| Корень приложения сразу ведёт на список студентов: отдельной главной
| страницы в проекте нет.
*/
Route::redirect('/', '/students');

/*
| Полный набор маршрутов не нужен: редактирование не входит в задание.
| Для удаления используется DELETE /students/{student}.
*/
Route::resource('students', StudentController::class)
    ->only(['index', 'create', 'store', 'destroy']);
