@extends('admin.dashboard')

@section('title', 'Заказы')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4"><i class="fa-solid fa-cart-shopping me-2"></i>Список заказы</h3>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>№</th>
                <th>Заказчик</th>
                <th>Сумма</th>
                <th>Статус</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->name ?? 'Noma’lum' }}</td>
                    <td>${{ $order->total_price }}</td>
                    <td>
                        <span class="badge bg-{{ $order->status == 'завершенный' ? 'success' : ($order->status == 'отмененный' ? 'danger' : 'warning') }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                    <td align="center">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-eye"></i> Подробнее
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
