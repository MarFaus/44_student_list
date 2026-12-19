# Студенты

Учебный проект по теме **«Основы тестирования. Функциональное тестирование и разработка тест-кейсов»**.
Список студентов с поиском, сортировкой, пагинацией и добавлением записей. 24 функциональных теста на PHPUnit.

[![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![Tests](https://github.com/MarFaus/44_student_list/actions/workflows/tests.yml/badge.svg)](https://github.com/MarFaus/44_student_list/actions/workflows/tests.yml)
[![SQLite](https://img.shields.io/badge/SQLite-tests-003B57?logo=sqlite&logoColor=white)](https://www.sqlite.org/)

![Список студентов](docs/screenshots/students-index.jpg)

## Содержание

- [Что умеет](#что-умеет)
- [Быстрый старт](#быстрый-старт)
- [Тесты](#тесты)
- [Тест-кейсы](#тест-кейсы)
- [Маршруты](#маршруты)
- [База данных](#база-данных)
- [Структура проекта](#структура-проекта)
- [Почему редирект, а не 201](#почему-редирект-а-не-201)
- [Дизайн и доступность](#дизайн-и-доступность)

## Что умеет

- **Просмотр списка** студентов с пагинацией по 10 записей.
- **Поиск** по ФИО, группе и специальности с сохранением фильтра при переходах.
- **Сортировка** по любой колонке: ФИО, группа, специальность, курс.
- **Добавление** студента с серверной валидацией и русскими сообщениями об ошибках.
- **Удаление** с подтверждением действия.
- **Сводка** сверху: всего студентов, групп и специальностей.
- **Адаптивность**: на телефоне таблица превращается в карточки.
- **Доступность**: подписи полей, `aria-invalid`, `aria-sort`, видимый фокус, skip-link.

## Быстрый старт

### Windows — одна команда

Нужны только [PHP 8.3+](https://windows.php.net/) и [Composer](https://getcomposer.org/). Node.js не требуется.

```bat
git clone https://github.com/MarFaus/44_student_list.git
cd 44_student_list
start.bat
```

Скрипт сам установит зависимости, создаст `.env` и ключ, подготовит SQLite, выполнит миграции с демо-данными и откроет <http://127.0.0.1:8000>.

### Windows / Linux / macOS вручную

```bash
composer install
cp .env.example .env       # Windows: copy .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Или коротко:

```bash
composer setup   # зависимости, .env, ключ, миграции и демо-данные
composer dev     # запуск сервера
```

После запуска: <http://127.0.0.1:8000/students>.

### Требования

| Компонент | Версия |
|---|---|
| PHP | 8.3+ |
| Composer | 2.x |
| Расширения PHP | `mbstring`, `pdo_sqlite`, `sqlite3`, `openssl`, `tokenizer`, `xml` |
| Node.js | не нужен |

## Тесты

```bash
php artisan test
```

Ожидаемый результат:

```text
Tests:    24 passed (71 assertions)
Duration: ~1.3s
```

Проверяются создание, валидация обязательных полей, диапазон курса, формат и уникальность email, просмотр списка, удаление, граничная длина группы, поиск, сортировка, пагинация и экранирование HTML.

Файлы тестов:

- `tests/Feature/StudentFeatureTest.php` — 13 тестов по тест-кейсам TC-01…TC-13;
- `tests/Feature/StudentIndexTest.php` — 8 тестов списка;
- `tests/Feature/ExampleTest.php` — 2 теста маршрутов.

Тесты используют SQLite `:memory:` (`phpunit.xml`), поэтому не затрагивают рабочие данные. Подробная таблица — в [`docs/TEST-CASES.md`](docs/TEST-CASES.md).

## Тест-кейсы

| ID | Сценарий | Метод теста | Статус |
|---|---|---|---|
| TC-01 | Корректное создание студента | `test_student_can_be_created` | ✅ |
| TC-02 | Без `full_name` | `test_full_name_is_required` | ✅ |
| TC-03 | Без `group_name` | `test_group_name_is_required` | ✅ |
| TC-04 | Без `specialty` | `test_specialty_is_required` | ✅ |
| TC-05 | `course = 5` | `test_course_must_be_between_one_and_four` | ✅ |
| TC-06 | Неверный email | `test_email_must_be_valid` | ✅ |
| TC-07 | Повтор email | `test_email_must_be_unique` | ✅ |
| TC-08 | Студент виден в списке | `test_student_appears_in_list` | ✅ |
| TC-09 | Удаление студента | `test_student_can_be_deleted` | ✅ |
| TC-10 | Группа ровно 30 символов | `test_group_name_of_exactly_thirty_characters_is_allowed` | ✅ |
| TC-11 | Группа 31 символ | `test_group_name_longer_than_thirty_characters_is_rejected` | ✅ |
| TC-12 | Обрезка пробелов и регистр email | `test_input_is_trimmed_and_email_is_normalized` | ✅ |
| TC-13 | Форма добавления доступна | `test_create_page_is_available` | ✅ |

Граничное значение из дополнительного задания: **30 символов принимается, 31 — отклоняется**.

## Маршруты

| Метод | URI | Действие | Имя |
|---|---|---|---|
| GET | `/` | редирект на `/students` | — |
| GET | `/students` | список, поиск, сортировка, пагинация | `students.index` |
| GET | `/students/create` | форма добавления | `students.create` |
| POST | `/students` | сохранение и редирект на список | `students.store` |
| DELETE | `/students/{student}` | удаление и редирект на список | `students.destroy` |

Параметры списка: `q` — поиск, `sort` — колонка, `direction` — `asc`/`desc`, `page` — страница.

## Правила валидации

| Поле | Правила |
|---|---|
| `full_name` | обязательно, строка, 2–120 символов |
| `group_name` | обязательно, строка, 2–30 символов |
| `specialty` | обязательно, строка, 2–120 символов |
| `course` | обязательно, целое число 1–4 |
| `email` | обязательно, корректный email, до 190 символов, уникальный |

Пробелы по краям обрезаются, email приводится к нижнему регистру: ` ALIYA@Example.com ` не создаст дубль.

## База данных

### По умолчанию — SQLite

Файл `database/database.sqlite`. Ничего устанавливать не нужно, проект запускается сразу.

### Вариант из задания — MySQL `forstudtest`

```sql
CREATE DATABASE forstudtest CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Готовый файл: [`database/forstudtest.sql`](database/forstudtest.sql). Затем в `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=forstudtest
DB_USERNAME=root
DB_PASSWORD=
```

И команда:

```bash
php artisan migrate:fresh --seed
```

Миграции одинаковые для SQLite и MySQL. SQLite выбран по умолчанию, чтобы проект запускался без локального MySQL-сервера.

### Тестовая база на MySQL

Создайте `forstudtest_test` и замените блок `<php>` в `phpunit.xml`:

```xml
<env name="DB_CONNECTION" value="mysql"/>
<env name="DB_HOST" value="127.0.0.1"/>
<env name="DB_DATABASE" value="forstudtest_test"/>
<env name="DB_USERNAME" value="root"/>
<env name="DB_PASSWORD" value=""/>
```

## Структура проекта

```text
app/
├── Http/
│   ├── Controllers/StudentController.php   # список, создание, удаление
│   └── Requests/StoreStudentRequest.php    # валидация и русские сообщения
└── Models/Student.php                      # fillable, casts, поиск

database/
├── factories/StudentFactory.php
├── migrations/*_create_students_table.php
├── seeders/StudentSeeder.php
└── forstudtest.sql

docs/
├── TEST-CASES.md                           # таблица тест-кейсов
└── screenshots/                            # скриншоты интерфейса

resources/views/
├── layouts/app.blade.php
├── students/index.blade.php
├── students/create.blade.php
└── vendor/pagination/students.blade.php

public/
├── css/app.css                             # токены, сетка, адаптивность
└── js/app.js                               # подтверждение удаления

tests/Feature/
├── StudentFeatureTest.php                  # 13 тестов
├── StudentIndexTest.php                    # 8 тестов
└── ExampleTest.php                         # 2 теста
```

## Почему редирект, а не 201

В тексте задания есть противоречие: правило требует `201`, а тест-кейс TC-01 и готовый тест ожидают редирект на список. Проект следует тест-кейсу: `POST /students` возвращает `302` на `students.index` и сообщение в сессии. Для JSON API понадобился бы отдельный контроллер с ответом `201`.

## Дизайн и доступность

- один акцентный цвет (тёмно-зелёный) и нейтральная база;
- два семейства шрифтов: Georgia для заголовков, системный sans для интерфейса;
- отступы кратны 8 px, тач-таргеты от 44 px;
- состояния `hover`, `focus-visible`, `active`, `disabled`, ошибки полей;
- Lighthouse: **Accessibility 100**, **Best Practices 100**, **SEO 100**;
- `prefers-reduced-motion` отключает анимации.

Скриншоты: [список](docs/screenshots/students-index.jpg) · [форма](docs/screenshots/student-create.jpg) · [ошибки валидации](docs/screenshots/validation-errors.jpg).

## Отчёт

[docs/report/report.md](docs/report/report.md), Word-версия: `docs/report/Отчет_ПР44_Тестирование.docx`. Авторы: Глущенко, Мартыненко, Сулейменов.
