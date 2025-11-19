@extends('layouts.app')

@section('title', 'Buyurtmalar')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Sizning buyurtmalaringiz</h1>

    @if($orders->isEmpty())
        <p>Buyurtmalar mavjud emas.</p>
    @else
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Sana</th>
                    <th>Jami summa</th>
                    <th>Status</th>
                    <th>Harakat</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($order->date)->format('d.m.Y') }}</td>
                        <td>${{ number_format($order->total_price, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ $order->status == 'завершенный' ? 'success' : ($order->status == 'ожидающий' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('user.orders.show',  $order->date) }}" class="btn btn-sm btn-outline-primary">
                                Batafsil
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>
    @endif
</div>
@endsection
