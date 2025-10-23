@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Панель управления проектами</h1>
    
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Сотрудники</h5>
                    <p class="card-text display-4">{{ \App\Models\Employee::count() }}</p>
                    <a href="{{ route('employees.index') }}" class="text-white">Подробнее →</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Отделы</h5>
                    <p class="card-text display-4">{{ \App\Models\Department::count() }}</p>
                    <a href="{{ route('departments.index') }}" class="text-white">Подробнее →</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Проекты</h5>
                    <p class="card-text display-4">{{ \App\Models\Project::count() }}</p>
                    <a href="{{ route('projects.index') }}" class="text-white">Подробнее →</a>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h5 class="card-title">Договоры</h5>
                    <p class="card-text display-4">{{ \App\Models\Contract::count() }}</p>
                    <a href="{{ route('contracts.index') }}" class="text-white">Подробнее →</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Активные проекты -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Активные проекты</h5>
                </div>
                <div class="card-body">
                    @php
                        $activeProjects = \App\Models\Project::where('status', 'active')->get();
                    @endphp
                    
                    @if($activeProjects->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Название</th>
                                        <th>Руководитель</th>
                                        <th>Дата начала</th>
                                        <th>Дата окончания</th>
                                        <th>Бюджет</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activeProjects as $project)
                                    <tr>
                                        <td>{{ $project->title }}</td>
                                        <td>
                                            @if($project->manager)
                                                {{ $project->manager->name }}
                                            @else
                                                <span class="text-muted">Не назначен</span>
                                            @endif
                                        </td>
                                        <td>{{ $project->start_date->format('d.m.Y') }}</td>
                                        <td>{{ $project->end_date ? $project->end_date->format('d.m.Y') : 'Не указана' }}</td>
                                        <td>{{ number_format($project->budget, 2, ',', ' ') }} ₽</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">Нет активных проектов</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Быстрые действия -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Быстрые действия</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('employees.create') }}" class="btn btn-primary">Добавить сотрудника</a>
                    <a href="{{ route('projects.create') }}" class="btn btn-success">Создать проект</a>
                    <a href="{{ route('contracts.create') }}" class="btn btn-warning">Добавить договор</a>
                    <a href="{{ route('departments.create') }}" class="btn btn-info">Создать отдел</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection