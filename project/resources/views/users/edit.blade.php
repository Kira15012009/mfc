@extends('layouts.app')

@section('title', 'Редактирование пользователя')

@section('content')
<div class="form-card">
    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Логин</label>
            <input type="text" name="login" class="form-control" value="{{ $user->login }}" required>
        </div>
        <div class="form-group">
            <label>Новый пароль (оставьте пустым, если не меняете)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="form-group">
            <label>Роль</label>
            <select name="role" class="form-control" required>
                <option value="employee" {{ $user->role === 'employee' ? 'selected' : '' }}>Сотрудник МФЦ</option>
                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Администратор</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Обновить</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Отмена</a>
    </form>
</div>
@endsection