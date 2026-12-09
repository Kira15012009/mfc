@extends('layouts.app')

@section('title', 'Отделения МФЦ')

@section('content')
<div style="margin-bottom: 20px;">
    <a href="{{ route('departments.create') }}" class="btn btn-primary">Добавить отделение</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Адрес</th>
                <th>Телефон</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($departments as $department)
            <tr>
                <td>{{ $department->id }}</td>
                <td>{{ $department->name }}</td>
                <td>{{ $department->address }}</td>
                <td>{{ $department->phone ?? '-' }}</td>
                <td>
                    <a href="{{ route('departments.edit', $department) }}" class="btn btn-secondary btn-sm">Ред.</a>
                    <form action="{{ route('departments.destroy', $department) }}" method="POST" style="display:inline;">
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