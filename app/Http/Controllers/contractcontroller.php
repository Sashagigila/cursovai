<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function index()
    {
        $contracts = Contract::with('projects')->get();
        return view('contracts.index', compact('contracts'));
    }

    public function create()
    {
        return view('contracts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'number' => 'required|string|unique:contracts',
            'client' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'total_sum' => 'required|numeric|min:0',
            'status' => 'required|in:active,completed,terminated'
        ]);

        Contract::create($request->all());

        return redirect()->route('contracts.index')->with('success', 'Договор успешно создан!');
    }

    public function show(Contract $contract)
    {
        $contract->load('projects');
        return view('contracts.show', compact('contract'));
    }

    public function edit(Contract $contract)
    {
        return view('contracts.edit', compact('contract'));
    }

    public function update(Request $request, Contract $contract)
    {
        $request->validate([
            'number' => 'required|string|unique:contracts,number,' . $contract->id,
            'client' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'total_sum' => 'required|numeric|min:0',
            'status' => 'required|in:active,completed,terminated'
        ]);

        $contract->update($request->all());

        return redirect()->route('contracts.index')->with('success', 'Договор успешно обновлен!');
    }

    public function destroy(Contract $contract)
    {
        // Проверяем, есть ли привязанные проекты
        if ($contract->projects()->count() > 0) {
            return redirect()->route('contracts.index')->with('error', 'Нельзя удалить договор с привязанными проектами!');
        }

        $contract->delete();
        return redirect()->route('contracts.index')->with('success', 'Договор успешно удален!');
    }
}