<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique(); // Номер договора
            $table->string('client'); // Клиент
            $table->text('description')->nullable(); // Описание - ДОЛЖЕН БЫТЬ!
            $table->date('start_date'); // Дата начала
            $table->date('end_date'); // Дата окончания
            $table->decimal('total_sum', 12, 2); // Общая сумма
            $table->enum('status', ['active', 'completed', 'terminated'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};