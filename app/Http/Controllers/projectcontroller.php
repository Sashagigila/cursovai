<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Employee;
use App\Models\Contract;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with(['manager', 'contracts'])->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $managers = Employee::all();
        $contracts = Contract::all();
        return view('projects.create', compact('managers', 'contracts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'status' => 'required|in:planning,active,completed,cancelled',
            'budget' => 'required|numeric|min:0',
            'manager_id' => 'nullable|exists:employees,id',
            'contracts' => 'nullable|array',
            'percentages' => 'nullable|array'
        ]);

        $project = Project::create($request->all());

        // Привязываем договоры с процентами финансирования
        if ($request->has('contracts')) {
            $contractData = [];
            foreach ($request->contracts as $index => $contractId) {
                $percentage = $request->percentages[$index] ?? 0;
                $contractData[$contractId] = ['percentage' => $percentage];
            }
            $project->contracts()->sync($contractData);
        }

        return redirect()->route('projects.index')->with('success', 'Проект успешно создан!');
    }

    public function show(Project $project)
    {
        $project->load(['manager', 'contracts']);
        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $managers = Employee::all();
        $contracts = Contract::all();
        $project->load('contracts');
        
        return view('projects.edit', compact('project', 'managers', 'contracts'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'status' => 'required|in:planning,active,completed,cancelled',
            'budget' => 'required|numeric|min:0',
            'manager_id' => 'nullable|exists:employees,id',
            'contracts' => 'nullable|array',
            'percentages' => 'nullable|array'
        ]);

        $project->update($request->all());

        // Обновляем привязку договоров
        if ($request->has('contracts')) {
            $contractData = [];
            foreach ($request->contracts as $index => $contractId) {
                $percentage = $request->percentages[$index] ?? 0;
                $contractData[$contractId] = ['percentage' => $percentage];
            }
            $project->contracts()->sync($contractData);
        }

        return redirect()->route('projects.index')->with('success', 'Проект успешно обновлен!');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Проект успешно удален!');
    }
}