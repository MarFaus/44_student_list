<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Создаёт таблицу студентов.
     *
     * Длины полей согласованы с правилами валидации:
     * группа — не больше 30 символов (граничное значение проверяется в тестах),
     * email — 190 символов, чтобы уникальный индекс помещался в utf8mb4.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 120);
            $table->string('group_name', 30);
            $table->string('specialty', 120);
            $table->unsignedTinyInteger('course');
            $table->string('email', 190)->unique();
            $table->timestamps();

            // Сортировка списка по группе и курсу выполняется на каждой странице.
            $table->index(['group_name', 'course']);
        });
    }

    /**
     * Удаляет таблицу студентов.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
