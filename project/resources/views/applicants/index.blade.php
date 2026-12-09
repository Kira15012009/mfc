@extends('layouts.app')

@section('title', 'Заявители')

@section('content')
<div style="margin-bottom: 20px;">
    <a href="{{ route('applicants.create') }}" class="btn btn-primary">Добавить заявителя</a>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>ФИО</th>
                <th>Роль</th>
                <th>Телефон</th>
                <th>Email</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($applicants as $applicant)
            <tr>
                <td>{{ $applicant->id }}</td>
                <td>{{ $applicant->full_name }}</td>
                <td>{{ $applicant->role }}</td>
                <td>{{ $applicant->phone ?? '-' }}</td>
                <td>{{ $applicant->email ?? '-' }}</td>
                <td>
                    <a href="{{ route('applicants.edit', $applicant) }}" class="btn btn-secondary btn-sm">Ред.</a>
                    <form action="{{ route('applicants.destroy', $applicant) }}" method="POST" style="display:inline;">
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