@extends('admin.dashboard')

@section('title', 'Buyurtma tafsilotlari')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">
        <i class="fa-solid fa-receipt me-2"></i> Buyurtma #{{ $order->id }} tafsilotlari
    </h3>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3">🧑‍💼 Foydalanuvchi ma’lumotlari</h5>
            <ul class="list-group mb-3">
                <li class="list-group-item"><strong>Ism:</strong> {{ $order->user->name ?? 'Noma’lum' }}</li>
                <li class="list-group-item"><strong>Email:</strong> {{ $order->user->email ?? '-' }}</li>
                <li class="list-group-item"><strong>Buyurtma sanasi:</strong> {{ $order->created_at->format('d.m.Y H:i') }}</li>
            </ul>

            <h5 class="mb-3">💰 Buyurtma tafsilotlari</h5>
            <ul class="list-group mb-3">
                <li class="list-group-item"><strong>Umumiy summa:</strong> ${{ number_format($order->total_price, 2) }}</li>
                <li class="list-group-item"><strong>Dostavka turi:</strong> {{ $order->delivery_method ?? '-' }}</li>
                <li class="list-group-item"><strong>Dostavka joyi:</strong> {{ $order->delivery_address ?? '-' }}</li>
                <li class="list-group-item"><strong>To`lov turi:</strong> {{ $order->payment_method ?? '-' }}</li>
                <li class="list-group-item">
                    <strong>Holati:</strong>
                    <span class="badge bg-{{ $order->status == 'завершенный' ? 'success' : ($order->status == 'отмененный' ? 'danger' : ($order->status == 'ожидающий' ? 'info' : 'warning')) }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </li>
            </ul>
        </div>
    </div>

    <!-- 🛒 Buyurtmadagi mahsulotlar -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3">🛍️ Mahsulotlar</h5>
            @if($order->items->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Mahsulot nomi</th>
                                <th>Son</th>
                                <th>Narx (bir dona)</th>
                                <th>Jami</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->product->name ?? 'Noma’lum mahsulot' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>${{ number_format($item->quantity * $item->price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">Bu buyurtmaga mahsulotlar biriktirilmagan.</p>
            @endif
        </div>
    </div>

    <!-- 🔄 Holat o‘zgartirish -->
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="status" class="form-label"><strong>Holatini o‘zgartirish:</strong></label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-rotate"></i> Yangilash
                </button>
                <a href="{{ route('admin.orders') }}" class="btn btn-secondary ms-2">
                    <i class="fa-solid fa-arrow-left"></i> Ortga
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
