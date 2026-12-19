# Отчёт по практической работе 44. Функциональное тестирование и разработка тест-кейсов

**Цель:** составить тест-кейсы для функций просмотра и добавления студентов и проверить их автоматическими тестами Laravel.

**Среда:** Windows 11, PHP 8.3, Laravel 13, PHPUnit, тестовая база SQLite в памяти (настроена в `phpunit.xml`).

## 1. Требования

По заданию `GET /students` возвращает список и статус 200, а `POST /students` принимает `full_name`, `group_name`, `specialty`, `course` и `email`. Все поля обязательны, курс от 1 до 4, email корректный и уникальный. Некорректный запрос не создаёт запись.

В задании есть противоречие: в правилах сказано, что успешный запрос возвращает 201, а тест-кейс TC-01 и готовый тест из методички ждут перенаправления на список. Мы пошли за тест-кейсом: приложение работает через HTML-форму, поэтому после сохранения возвращает 302 на `students.index` и сообщение об успехе. Для JSON API пришлось бы делать отдельный контроллер с ответом 201.

## 2. Тест-кейсы

Тест-кейсы составлены до написания тестов. Полная таблица с предусловиями и фактическим результатом лежит в `docs/TEST-CASES.md`, здесь основные:

| ID | Сценарий | Ожидаемый результат | Метод теста | Статус |
|---|---|---|---|---|
| TC-01 | POST с корректными данными | 302 на список, сообщение, запись в БД | `test_student_can_be_created` | Пройден |
| TC-02 | нет `full_name` | ошибка `full_name`, записей 0 | `test_full_name_is_required` | Пройден |
| TC-03 | нет `group_name` | ошибка `group_name`, записей 0 | `test_group_name_is_required` | Пройден |
| TC-04 | нет `specialty` | ошибка `specialty`, записей 0 | `test_specialty_is_required` | Пройден |
| TC-05 | `course = 5` | ошибка `course`, записей 0 | `test_course_must_be_between_one_and_four` | Пройден |
| TC-06 | `email = invalid-email` | ошибка `email`, записей 0 | `test_email_must_be_valid` | Пройден |
| TC-07 | повторный email | ошибка `email`, запись одна | `test_email_must_be_unique` | Пройден |
| TC-08 | GET после добавления | 200, данные студента на странице | `test_student_appears_in_list` | Пройден |
| TC-09 | DELETE существующего | 302 на список, записи нет | `test_student_can_be_deleted` | Пройден |
| TC-10 | группа ровно 30 символов | запись создана | `test_group_name_of_exactly_thirty_characters_is_allowed` | Пройден |
| TC-11 | группа 31 символ | ошибка `group_name` | `test_group_name_longer_than_thirty_characters_is_rejected` | Пройден |

TC-10 и TC-11 закрывают дополнительное задание про граничное значение: 30 символов принимается, 31 уже нет. Кроме этого написаны тесты на поиск, сортировку, пагинацию, пустой список и экранирование HTML (TC-12 – TC-21 в `docs/TEST-CASES.md`).

## 3. Запуск тестов

Тесты используют `RefreshDatabase`, поэтому каждый начинается с пустой базы и не трогает рабочие данные. Методичка предлагает отдельную базу MySQL `forstudtest`; дамп для неё лежит в `database/forstudtest.sql`, а по умолчанию тесты идут на SQLite в памяти, так быстрее и не нужен сервер БД.

```
php artisan test --filter=StudentFeatureTest

   PASS  Tests\Feature\StudentFeatureTest
  ✓ student can be created
  ✓ full name is required
  ✓ group name is required
  ✓ specialty is required
  ✓ course must be between one and four
  ✓ email must be valid
  ✓ email must be unique
  ✓ student appears in list
  ✓ student can be deleted
  ✓ group name of exactly thirty characters is allowed
  ✓ group name longer than thirty characters is rejected
  ✓ input is trimmed and email is normalized
  ✓ create page is available
  Tests:    13 passed (46 assertions)
```

Полный набор `php artisan test`: 24 теста, 71 проверка, все пройдены.

## 4. Как тест проверяет результат

В каждом тесте проверяется не только статус ответа, но и состояние базы. Например, в TC-02 `assertSessionHasErrors(['full_name'])` подтверждает, что ошибка относится именно к ФИО, а `assertDatabaseCount('students', 0)` показывает, что запись не появилась. Без второй проверки тест прошёл бы и в том случае, если контроллер вывел бы ошибку, но всё равно сохранил студента.

## 5. Интерфейс

![Список студентов](../screenshots/students-index.jpg)

![Форма добавления](../screenshots/student-create.jpg)

![Ошибки проверки](../screenshots/validation-errors.jpg)

## Вывод

Все 11 тест-кейсов из задания и 10 дополнительных проходят. Тесты подтверждают, что неверные данные не попадают в базу и что граница длины группы стоит ровно на 30 символах. Зелёные тесты не доказывают, что ошибок нет совсем: они показывают, что проверенные сценарии работают, и сразу покажут, если после правок что-то из этого сломается.

Репозиторий: https://github.com/MarFaus/44_student_list
