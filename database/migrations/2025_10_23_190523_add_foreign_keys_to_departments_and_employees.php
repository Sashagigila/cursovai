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
    Schema::table('employees', function (Blueprint $table) {
        $table->foreignId('department_id')->after('position')->constrained()->onDelete('cascade');
    });

    Schema::table('departments', function (Blueprint $table) {
        $table->foreignId('head_id')->after('name')->nullable()->constrained('employees');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('departments_and_employees', function (Blueprint $table) {
            //
        });
    }
};
