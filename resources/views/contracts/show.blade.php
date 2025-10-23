@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Договор №{{ $contract->number }}</h1>
    
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Основная информация</h5>
            <p><strong>Клиент:</strong> {{ $contract->client }}</p>
            <p><strong>Описание:</strong> {{ $contract->description ?? 'Не указано' }}</p>
            <p><strong>Дата начала:</strong> {{ $contract->start_date->format('d.m.Y') }}</p>
            <p><strong>Дата окончания:</strong> {{ $contract->end_date->format('d.m.Y') }}</p>
            <p><strong>Общая сумма:</strong> {{ number_format($contract->total_sum, 2, ',', ' ') }} ₽</p>
            <p><strong>Статус:</strong> 
                <span class="badge 
                    @if($contract->status == 'active') bg-success
                    @elseif($contract->status == 'completed') bg-secondary
                    @else bg-danger @endif">
                    {{ $contract->status }}
                </span>
            </p>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Проекты по этому договору</h5>
        </div>
        <div class="card-body">
            @if($contract->projects->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Название проекта</th>
                                <th>Процент финансирования</th>
                                <th>Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($contract->projects as $project)
                            <tr>
                                <td>{{ $project->title }}</td>
                                <td>{{ $project->pivot->percentage }}%</td>
                                <td>{{ number_format(($project->pivot->percentage / 100) * $contract->total_sum, 2, ',', ' ') }} ₽</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">Нет привязанных проектов</p>
            @endif
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('contracts.edit', $contract->id) }}" class="btn btn-warning">Редактировать</a>
        <a href="{{ route('contracts.index') }}" class="btn btn-secondary">Назад к списку</a>
    </div>
</div>
@endsection