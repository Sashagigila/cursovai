@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Профиль пользователя</div>

                <div class="card-body">
                    <p><strong>Имя:</strong> {{ Auth::user()->name }}</p>
                    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                    <p><strong>Роли:</strong> 
                        @foreach(Auth::user()->getRoleNames() as $role)
                            <span class="badge bg-primary">{{ $role }}</span>
                        @endforeach
                    </p>
                    
                    @hasrole('admin')
                    <div class="alert alert-info">
                        Вы имеете права администратора и можете управлять всей системой.
                    </div>
                    @endhasrole
                    
                    @hasrole('manager')
                    <div class="alert alert-warning">
                        Вы имеете права руководителя отдела.
                    </div>
                    @endhasrole
                    
                    @hasrole('employee')
                    <div class="alert alert-success">
                        Вы имеете права сотрудника.
                    </div>
                    @endhasrole
                </div>
            </div>
        </div>
    </div>
</div>
@endsection