<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Основные CRUD маршруты
Route::middleware(['auth'])->group(function () {
    Route::resource('departments', DepartmentController::class);
    Route::resource('employees', EmployeeController::class);
    Route::resource('projects', ProjectController::class);
    Route::resource('contracts', ContractController::class);
    
    // Маршруты для отчетов
    Route::get('/reports/employees-by-category', [ReportController::class, 'employeesByCategory'])->name('reports.employees-by-category');
    Route::get('/reports/projects-by-status', [ReportController::class, 'projectsByStatus'])->name('reports.projects-by-status');
    Route::get('/reports/contracts-summary', [ReportController::class, 'contractsSummary'])->name('reports.contracts-summary');
    
    // Профиль пользователя
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
});

require __DIR__.'/auth.php';