@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Редактировать сотрудника</h1>
    
    <form action="{{ route('employees.update', $employee->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="name" class="form-label">ФИО *</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $employee->name) }}" required>
        </div>
        
        <div class="mb-3">
            <label for="position" class="form-label">Должность *</label>
            <input type="text" class="form-control" id="position" name="position" value="{{ old('position', $employee->position) }}" required>
        </div>
        
        <div class="mb-3">
            <label for="department_id" class="form-label">Отдел *</label>
            <select class="form-control" id="department_id" name="department_id" required>
                <option value="">Выберите отдел</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}" {{ (old('department_id', $employee->department_id) == $department->id) ? 'selected' : '' }}>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="mb-3">
            <label for="category" class="form-label">Категория *</label>
            <select class="form-control" id="category" name="category" required>
                <option value="">Выберите категорию</option>
                <option value="конструктор" {{ (old('category', $employee->category) == 'конструктор') ? 'selected' : '' }}>Конструктор</option>
                <option value="инженер" {{ (old('category', $employee->category) == 'инженер') ? 'selected' : '' }}>Инженер</option>
                <option value="техник" {{ (old('category', $employee->category) == 'техник') ? 'selected' : '' }}>Техник</option>
                <option value="лаборант" {{ (old('category', $employee->category) == 'лаборант') ? 'selected' : '' }}>Лаборант</option>
                <option value="обслуживающий персонал" {{ (old('category', $employee->category) == 'обслуживающий персонал') ? 'selected' : '' }}>Обслуживающий персонал</option>
            </select>
        </div>
        
        <div class="mb-3">
            <label for="attributes" class="form-label">Атрибуты</label>
            <textarea class="form-control" id="attributes" name="attributes" rows="3">{{ old('attributes', $employee->attributes) }}</textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">Обновить</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection