@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Редактировать отдел</h1>
    
    <form action="{{ route('departments.update', $department->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="name" class="form-label">Название отдела *</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $department->name) }}" required>
        </div>
        
        <div class="mb-3">
            <label for="head_id" class="form-label">Руководитель отдела</label>
            <select class="form-control" id="head_id" name="head_id">
                <option value="">Выберите руководителя</option>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}" {{ (old('head_id', $department->head_id) == $employee->id) ? 'selected' : '' }}>
                        {{ $employee->name }} ({{ $employee->position }})
                    </option>
                @endforeach
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Обновить</button>
        <a href="{{ route('departments.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection