@extends('layouts.app')

@section('title', 'Заявления')

@section('content')
<div style="margin-bottom: 20px;">
    <a href="{{ route('applications.create') }}" class="btn btn-primary">Создать заявление</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Заявитель</th>
                <th>Отделение</th>
                <th>Статус</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($applications as $app)
            <tr>
                <td>{{ $app->id }}</td>
                <td>{{ $app->applicant->full_name }}</td>
                <td>{{ $app->department->name }}</td>
                <td>
                    <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; 
                        background-color: {{ $app->status === 'Готово' ? 'rgba(16, 185, 129, 0.2)' : ($app->status === 'Отказ' ? 'rgba(239, 68, 68, 0.2)' : 'rgba(59, 130, 246, 0.2)') }};
                        color: {{ $app->status === 'Готово' ? '#10b981' : ($app->status === 'Отказ' ? '#ef4444' : '#3b82f6') }};">
                        {{ $app->status }}
                    </span>
                </td>
                <td>{{ $app->created_at->format('d.m.Y H:i') }}</td>
                <td>
                    <a href="{{ route('applications.edit', $app) }}" class="btn btn-secondary btn-sm">Ред.</a>
                    <form action="{{ route('applications.destroy', $app) }}" method="POST" style="display:inline;">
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