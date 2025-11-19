@extends('layouts.app')

@section('title', 'Sevimlilar')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Sevimlilar</h1>

    @if($wishlistItems->isEmpty())
        <p>Sizning sevimlilar ro‘yxatingiz bo‘sh.</p>
    @else
        <div class="row row-cols-1 row-cols-md-4 g-3">
            @foreach($wishlistItems as $item)
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        @if($item->product->image)
                            <img src="{{ asset('img/' . $item->product->image) }}" class="card-img-top" alt="{{ $item->product->name }}">
                        @else
                            <span class="text-muted">Yo‘q</span>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $item->product->name }}</h5>
                            <p class="fw-bold">Narxi: ${{ number_format($item->product->price, 2) }}</p>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <form action="{{ route('user.wishlist.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fa-solid fa-trash me-1"></i> O‘chirish
                                </button>
                            </form>

                            <a href="{{ route('user.products.show', $item->product->id) }}" class="btn btn-sm btn-outline-secondary">
                                Batafsil
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
