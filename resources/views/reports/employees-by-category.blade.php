@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Отчет: Сотрудники по категориям</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Назад к панели</a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Распределение сотрудников по категориям</h5>
        </div>
        <div class="card-body">
            @if($employeesByCategory->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Категория</th>
                                <th>Количество сотрудников</th>
                                <th>Процент от общего числа</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalEmployees = \App\Models\Employee::count();
                            @endphp
                            @foreach($employeesByCategory as $item)
                            <tr>
                                <td>
                                    @switch($item->category)
                                        @case('конструктор')
                                            <span class="badge bg-primary">{{ $item->category }}</span>
                                            @break
                                        @case('инженер')
                                            <span class="badge bg-success">{{ $item->category }}</span>
                                            @break
                                        @case('техник')
                                            <span class="badge bg-warning">{{ $item->category }}</span>
                                            @break
                                        @case('лаборант')
                                            <span class="badge bg-info">{{ $item->category }}</span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ $item->category }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    <strong>{{ $item->count }}</strong> сотрудников
                                </td>
                                <td>
                                    @if($totalEmployees > 0)
                                        {{ number_format(($item->count / $totalEmployees) * 100, 1) }}%
                                    @else
                                        0%
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                            @if($totalEmployees > 0)
                            <tr class="table-primary">
                                <td><strong>Всего:</strong></td>
                                <td><strong>{{ $totalEmployees }} сотрудников</strong></td>
                                <td><strong>100%</strong></td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                
                <!-- Простая визуализация -->
                <div class="mt-4">
                    <h6>Визуальное представление:</h6>
                    <div class="progress" style="height: 25px;">
                        @foreach($employeesByCategory as $item)
                            @if($totalEmployees > 0)
                                @php
                                    $percentage = ($item->count / $totalEmployees) * 100;
                                @endphp
                                <div class="progress-bar 
                                    @if($item->category == 'конструктор') bg-primary
                                    @elseif($item->category == 'инженер') bg-success
                                    @elseif($item->category == 'техник') bg-warning
                                    @elseif($item->category == 'лаборант') bg-info
                                    @else bg-secondary @endif" 
                                    role="progressbar" 
                                    style="width: {{ $percentage }}%" 
                                    title="{{ $item->category }}: {{ number_format($percentage, 1) }}%">
                                    {{ $item->category }} ({{ $item->count }})
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Нет данных о сотрудниках для отображения.
                </div>
            @endif
        </div>
    </div>
    
    <div class="mt-3">
        <a href="{{ route('employees.index') }}" class="btn btn-primary">Перейти к списку сотрудников</a>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">На главную</a>
    </div>
</div>
@endsection