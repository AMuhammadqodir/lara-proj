@extends('layouts.app')

@section('title', 'Buyurtmalar - ' . \Carbon\Carbon::parse($createdAt)->format('d.m.Y'))

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Buyurtmalar ({{ \Carbon\Carbon::parse($createdAt)->format('d.m.Y') }})</h1>

    <p><b>Status:</b> 
        <span class="badge bg-{{ $status == 'completed' ? 'success' : ($status == 'pending' ? 'warning' : 'secondary') }}">
            {{ ucfirst($status) }}
        </span>
    </p>
    <p><b>Umumiy summa:</b> ${{ number_format($totalPrice, 2) }}</p>

    <hr>

    <h4>Mahsulotlar:</h4>
    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>Rasm</th>
                <th>Mahsulot nomi</th>
                <th>Narxi</th>
                <th>Soni</th>
                <th>Jami</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                @foreach($order->items as $item)
                    <tr>
                        <td class="text-center">
                            @if($item->product->image)
                                <img src="{{ asset('img/' . $item->product->image) }}" 
                                     alt="{{ $item->product->name }}" 
                                     width="60" height="60" 
                                     class="rounded shadow-sm">
                            @else
                                <span class="text-muted fst-italic">Yo‘q</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $item->product->name }}</td>
                        <td>${{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td class="fw-bold text-success">
                            ${{ number_format($item->price * $item->quantity, 2) }}
                        </td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('user.orders') }}" class="btn btn-secondary mt-3">
        ⬅ Buyurtmalar ro‘yxatiga qaytish
    </a>
</div>
@endsection
