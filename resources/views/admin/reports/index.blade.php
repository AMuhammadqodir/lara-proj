@extends('admin.dashboard')

@section('title', 'Отчеты')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4"><i class="fa-solid fa-chart-line me-2"></i> Отчеты</h3>

    <div class="row">
        <!-- Umumiy buyurtmalar -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 bg-primary text-white">
                <div class="card-body text-center">
                    <h5>Общее заказы</h5>
                    <h2>{{ $totalOrders }}</h2>
                </div>
            </div>
        </div>

        <!-- Tugallangan buyurtmalar -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 bg-success text-white">
                <div class="card-body text-center">
                    <h5>Завершенные заказы</h5>
                    <h2>{{ $completedOrders }}</h2>
                </div>
            </div>
        </div>

        <!-- Jami daromad -->
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 bg-warning text-dark">
                <div class="card-body text-center">
                    <h5>Общий доход</h5>
                    <h2>${{ number_format($totalRevenue, 2) }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Eng ko‘p sotilgan mahsulotlar -->
    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <h5 class="mb-3"><i class="fa-solid fa-star me-2"></i> Самые продаваемые товары</h5>

            @if($topProducts->count() > 0)
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Товар</th>
                            <th>Количество проданных</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topProducts as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->product->name ?? 'Noma’lum mahsulot' }}</td>
                                <td>{{ $item->total_sold }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">Hozircha sotuvlar mavjud emas.</p>
            @endif
        </div>
    </div>
</div>
@endsection
