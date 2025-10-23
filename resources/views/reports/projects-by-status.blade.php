@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Отчет: Проекты по статусам</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Назад к панели</a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Распределение проектов по статусам</h5>
        </div>
        <div class="card-body">
            @php
                $projectsByStatus = \App\Models\Project::select('status', \DB::raw('count(*) as count'))
                    ->groupBy('status')
                    ->get();
                $totalProjects = \App\Models\Project::count();
            @endphp
            
            @if($projectsByStatus->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Статус</th>
                                <th>Количество проектов</th>
                                <th>Процент</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projectsByStatus as $item)
                            <tr>
                                <td>
                                    @switch($item->status)
                                        @case('active')
                                            <span class="badge bg-success">Активный</span>
                                            @break
                                        @case('planning')
                                            <span class="badge bg-warning">Планирование</span>
                                            @break
                                        @case('completed')
                                            <span class="badge bg-secondary">Завершен</span>
                                            @break
                                        @case('cancelled')
                                            <span class="badge bg-danger">Отменен</span>
                                            @break
                                        @default
                                            <span class="badge bg-info">{{ $item->status }}</span>
                                    @endswitch
                                </td>
                                <td>{{ $item->count }}</td>
                                <td>
                                    @if($totalProjects > 0)
                                        {{ number_format(($item->count / $totalProjects) * 100, 1) }}%
                                    @else
                                        0%
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">Нет данных о проектах</p>
            @endif
        </div>
    </div>
</div>
@endsection