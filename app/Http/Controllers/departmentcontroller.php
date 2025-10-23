<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('head')->get();
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('departments.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'head_id' => 'nullable|exists:employees,id'
        ]);

        Department::create($request->all());
        return redirect()->route('departments.index')->with('success', 'Отдел успешно создан!');
    }

    public function show(Department $department)
    {
        return view('departments.show', compact('department'));
    }

    public function edit(Department $department)
    {
        $employees = Employee::all();
        return view('departments.edit', compact('department', 'employees'));
    }

    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'head_id' => 'nullable|exists:employees,id'
        ]);

        $department->update($request->all());
        return redirect()->route('departments.index')->with('success', 'Отдел успешно обновлен!');
    }

    public function destroy(Department $department)
    {
        // Проверяем, есть ли сотрудники в отделе
        if ($department->employees()->count() > 0) {
            return redirect()->route('departments.index')->with('error', 'Нельзя удалить отдел с сотрудниками!');
        }

        $department->delete();
        return redirect()->route('departments.index')->with('success', 'Отдел успешно удален!');
    }
}