<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('employees', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // ФИО
        $table->string('position'); // Должность
       // $table->foreignId('department_id')->constrained()->onDelete('cascade'); // Отдел
        $table->enum('category', ['конструктор', 'инженер', 'техник', 'лаборант', 'обслуживающий персонал']);
        $table->text('attributes')->nullable(); // Доп. атрибуты (свидетельства, оборудование)
        $table->timestamps();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
