@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Отчет: Сводка по договорам</h1>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Назад к панели</a>
    </div>
    
    <div class="row">
        <div class="col-md-4">
            <div class="card text-white bg-primary">
                <div class="card-body text-center">
                    <h5 class="card-title">Всего договоров</h5>
                    <p class="card-text display-4">{{ $totalContracts }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success">
                <div class="card-body text-center">
                    <h5 class="card-title">Активных договоров</h5>
                    <p class="card-text display-4">{{ $activeContracts }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-info">
                <div class="card-body text-center">
                    <h5 class="card-title">Общая сумма</h5>
                    <p class="card-text display-6">{{ number_format($totalContractSum, 2, ',', ' ') }} ₽</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection