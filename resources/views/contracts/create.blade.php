@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Добавить договор</h1>
    
    <form action="{{ route('contracts.store') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label for="number" class="form-label">Номер договора *</label>
            <input type="text" class="form-control" id="number" name="number" value="{{ old('number') }}" required>
        </div>
        
        <div class="mb-3">
            <label for="client" class="form-label">Клиент *</label>
            <input type="text" class="form-control" id="client" name="client" value="{{ old('client') }}" required>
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
                    <label for="end_date" class="form-label">Дата окончания *</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ old('end_date') }}" required>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="total_sum" class="form-label">Общая сумма *</label>
                    <input type="number" step="0.01" class="form-control" id="total_sum" name="total_sum" value="{{ old('total_sum', 0) }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="status" class="form-label">Статус *</label>
                    <select class="form-control" id="status" name="status" required>
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Активный</option>
                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Завершен</option>
                        <option value="terminated" {{ old('status') == 'terminated' ? 'selected' : '' }}>Расторгнут</option>
                    </select>
                </div>
            </div>
        </div>
        
        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="{{ route('contracts.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection