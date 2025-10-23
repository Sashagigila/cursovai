<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Название проекта
            $table->text('description')->nullable(); // Описание
            $table->date('start_date'); // Дата начала
            $table->date('end_date')->nullable(); // Дата окончания
            $table->enum('status', ['planning', 'active', 'completed', 'cancelled'])->default('planning');
            $table->decimal('budget', 12, 2)->default(0); // Бюджет
            $table->foreignId('manager_id')->nullable()->constrained('employees'); // Руководитель проекта
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};