@extends('admin.dashboard')

@section('title', 'Mahsulotlar ro‘yxati')

@section('content')
<div class="container">
    <h2 class="mb-4">📦 Список продукты</h2>
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>№</th>
                <th>Товар</th>
                <th>Категория</th>
                <th>Цена</th>
                <th>Количество</th>
                <th>Фото</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $index => $product)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category ? $product->category->name : 'Noma’lum' }}</td>
                    <td>${{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        @if($product->image)
                            <img src="{{ asset('img/' . $product->image) }}" width="60" alt="">
                        @else
                            <span class="text-muted">Нет</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-warning"><i class="fa fa-edit"></i></a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Вы подтверждаете удаление?')"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
