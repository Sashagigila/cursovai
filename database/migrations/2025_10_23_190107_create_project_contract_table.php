<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_contract', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('contract_id')->constrained()->onDelete('cascade');
            $table->integer('percentage'); // Процент финансирования (0-100)
            $table->timestamps();
            
            // Уникальный ключ чтобы один проект не мог быть привязан к одному договору дважды
            $table->unique(['project_id', 'contract_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_contract');
    }
};