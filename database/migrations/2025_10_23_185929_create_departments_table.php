<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('departments', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Название отдела
       // $table->foreignId('head_id')->nullable()->constrained('employees'); // HeadID (руководитель) - связь с сотрудником
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
