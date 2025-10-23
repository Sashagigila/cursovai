<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('role:admin');
    // }

    public function index()
    {
        $employees = Employee::with('department')->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $departments = Department::all(); 
        return view('employees.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'position' => 'required',
            'department_id' => 'required|exists:departments,id',
            'category' => 'required'
        ]);

        Employee::create($request->all());
        return redirect()->route('employees.index')->with('success', 'Сотрудник успешно добавлен!');
    }

    public function show(Employee $employee)
    {
        
    }

    public function edit(Employee $employee)
    {
        $departments = Department::all();
        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required',
            'position' => 'required',
            'department_id' => 'required|exists:departments,id',
            'category' => 'required'
        ]);

        $employee->update($request->all());
        return redirect()->route('employees.index')->with('success', 'Сотрудник успешно обновлен!');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Сотрудник успешно удален!');
    }
}