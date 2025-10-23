@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Список договоров</h1>
    
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    
    <a href="{{ route('contracts.create') }}" class="btn btn-primary mb-3">Добавить договор</a>
    
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Номер</th>
                    <th>Клиент</th>
                    <th>Дата начала</th>
                    <th>Дата окончания</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($contracts as $contract)
                <tr>
                    <td>{{ $contract->id }}</td>
                    <td>{{ $contract->number }}</td>
                    <td>{{ $contract->client }}</td>
                    <td>{{ $contract->start_date->format('d.m.Y') }}</td>
                    <td>{{ $contract->end_date->format('d.m.Y') }}</td>
                    <td>{{ number_format($contract->total_sum, 2, ',', ' ') }} ₽</td>
                    <td>
                        <span class="badge 
                            @if($contract->status == 'active') bg-success
                            @elseif($contract->status == 'completed') bg-secondary
                            @else bg-danger @endif">
                            {{ $contract->status }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('contracts.show', $contract->id) }}" class="btn btn-info btn-sm">Просмотр</a>
                        <a href="{{ route('contracts.edit', $contract->id) }}" class="btn btn-warning btn-sm">Редактировать</a>
                        <form action="{{ route('contracts.destroy', $contract->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Удалить договор?')">Удалить</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection