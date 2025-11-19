@extends('admin.dashboard')

@section('title', 'Users Management')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Список пользовители</h2>
    <a href="{{ route('admin.users.create') }}" class="btn btn-success">+ Добавить новые</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th><th>Имя</th><th>Email</th><th>Телефон</th><th>Аватар</th><th>Адрес</th><th>Статус</th><th>Действия</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->phone }}</td>
            <td>
                @if($user->image)
                    <img src="{{ asset('uploads/images/' . $user->image) }}" alt="Profile Image" class="img-thumbnail" width="150">
                @else
                    <span class="text-muted">Нет</span>
                @endif
            </td>
            <td>{{ $user->address }}</td>
            <td>{{ $user->role }}</td>
            <td>
                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary btn-sm">Изменить</a>
                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Удалить</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
