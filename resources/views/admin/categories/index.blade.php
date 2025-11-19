@extends('admin.partials.layout')
@section('title', 'Категории')

@section('content')
<div class="container">
    <h2 class="mb-4">📁 Категории</h2>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary mb-3">
        <i class="fa fa-plus"></i> Добавить категорию
    </a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Название</th>
                <th>Slug</th>
                <th>Описание</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $i => $cat)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $cat->name }}</td>
                    <td>{{ $cat->slug }}</td>
                    <td>{{ $cat->description }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
