@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-6">
            <!-- <img src="{{ asset('uploads/images/' . $product->image) }}" class="img-fluid" alt="{{ $product->name }}"> -->
            <img src="{{ asset('img/' . $product->image) }}"  class="img-fluid" alt="{{ $product->name }}">
        </div>
        <div class="col-md-6">
            <h2>{{ $product->name }}</h2>
            <p class="text-muted">{{ $product->category->name ?? 'No Category' }}</p>
            <h4 class="text-primary">${{ number_format($product->price, 2) }}</h4>
            <p>{{ $product->description }}</p>
            <form action="{{ route('user.cart.add', $product->id) }}" method="POST">
                @csrf
                <button class="btn btn-primary"><i class="fa-solid fa-cart-plus me-1"></i> Savatchaga qo‘shish</button>
            </form><br>
            <form action="{{ route('user.wishlist.add', $product->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="fa-solid fa-heart"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
