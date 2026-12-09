@extends('layouts.app')

@section('title', 'Новый пользователь')

@section('content')
<div class="form-card">
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Логин</label>
            <input type="text" name="login" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Пароль</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Роль</label>
            <select name="role" class="form-control" required>
                <option value="employee">Сотрудник МФЦ</option>
                <option value="admin">Администратор</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection