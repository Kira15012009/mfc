@extends('layouts.app')

@section('title', 'Пользователи')

@section('content')
<div style="margin-bottom: 20px;">
    <a href="{{ route('users.create') }}" class="btn btn-primary">Добавить пользователя</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Логин</th>
                <th>Роль</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->login }}</td>
                <td>{{ $user->role === 'admin' ? 'Администратор' : 'Сотрудник' }}</td>
                <td>
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-secondary btn-sm">Ред.</a>
                    <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Удалить?')">Удал.</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection