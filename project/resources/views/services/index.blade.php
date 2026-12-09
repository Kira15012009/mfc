@extends('layouts.app')

@section('title', 'Услуги')

@section('content')
<div style="margin-bottom: 20px;">
    <a href="{{ route('services.create') }}" class="btn btn-primary">Добавить услугу</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Название услуги</th>
                <th>Код</th>
                <th>Стоимость</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($services as $service)
            <tr>
                <td>{{ $service->id }}</td>
                <td>{{ $service->name }}</td>
                <td>{{ $service->code }}</td>
                <td>{{ $service->price }} ₽</td>
                <td>
                    <a href="{{ route('services.edit', $service) }}" class="btn btn-secondary btn-sm">Ред.</a>
                    <form action="{{ route('services.destroy', $service) }}" method="POST" style="display:inline;">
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