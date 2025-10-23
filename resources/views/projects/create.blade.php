@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Добавить проект</h1>
    
    <form action="{{ route('projects.store') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label for="title" class="form-label">Название проекта *</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
        </div>
        
        <div class="mb-3">
            <label for="description" class="form-label">Описание</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="start_date" class="form-label">Дата начала *</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="end_date" class="form-label">Дата окончания</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ old('end_date') }}">
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="status" class="form-label">Статус *</label>
                    <select class="form-control" id="status" name="status" required>
                        <option value="planning" {{ old('status') == 'planning' ? 'selected' : '' }}>Планирование</option>
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Активный</option>
                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Завершен</option>
                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Отменен</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="budget" class="form-label">Бюджет *</label>
                    <input type="number" step="0.01" class="form-control" id="budget" name="budget" value="{{ old('budget', 0) }}" required>
                </div>
            </div>
        </div>
        
        <div class="mb-3">
            <label for="manager_id" class="form-label">Руководитель проекта</label>
            <select class="form-control" id="manager_id" name="manager_id">
                <option value="">Выберите руководителя</option>
                @foreach($managers as $manager)
                    <option value="{{ $manager->id }}" {{ old('manager_id') == $manager->id ? 'selected' : '' }}>
                        {{ $manager->name }} ({{ $manager->position }})
                    </option>
                @endforeach
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection