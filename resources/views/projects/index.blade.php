@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Список проектов</h1>
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <a href="{{ route('projects.create') }}" class="btn btn-primary mb-3">Добавить проект</a>
    
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Статус</th>
                    <th>Дата начала</th>
                    <th>Дата окончания</th>
                    <th>Бюджет</th>
                    <th>Руководитель</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($projects as $project)
                <tr>
                    <td>{{ $project->id }}</td>
                    <td>{{ $project->title }}</td>
                    <td>
                        <span class="badge 
                            @if($project->status == 'active') bg-success
                            @elseif($project->status == 'completed') bg-secondary
                            @elseif($project->status == 'cancelled') bg-danger
                            @else bg-warning @endif">
                            {{ $project->status_text }}
                        </span>
                    </td>
                    <td>{{ $project->start_date->format('d.m.Y') }}</td>
                    <td>{{ $project->end_date ? $project->end_date->format('d.m.Y') : 'Не указана' }}</td>
                    <td>{{ number_format($project->budget, 2, ',', ' ') }} ₽</td>
                    <td>
                        @if($project->manager)
                            {{ $project->manager->name }}
                        @else
                            <span class="text-muted">Не назначен</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('projects.show', $project->id) }}" class="btn btn-info btn-sm">Просмотр</a>
                        <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-warning btn-sm">Редактировать</a>
                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Удалить проект?')">Удалить</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection