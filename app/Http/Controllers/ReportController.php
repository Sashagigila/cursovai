<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\Contract;
use App\Models\Department;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function employeesByCategory()
    {
        $employeesByCategory = Employee::select('category', \DB::raw('count(*) as count'))
            ->groupBy('category')
            ->get();
            
        return view('reports.employees-by-category', compact('employeesByCategory'));
    }

    public function projectsByStatus()
    {
        $projectsByStatus = Project::select('status', \DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();
            
        return view('reports.projects-by-status', compact('projectsByStatus'));
    }

    public function contractsSummary()
    {
        $totalContracts = Contract::count();
        $activeContracts = Contract::where('status', 'active')->count();
        $totalContractSum = Contract::sum('total_sum');
        
        return view('reports.contracts-summary', compact(
            'totalContracts', 
            'activeContracts', 
            'totalContractSum'
        ));
    }
}