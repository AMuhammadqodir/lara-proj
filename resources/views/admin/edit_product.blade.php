@extends('admin.dashboard')

@section('title','Edit Product')

@section('content')
<h2>Edit Product</h2>
<form action="{{ route('admin.products.update',$product->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="name" value="{{ $product->name }}" required>
    <input type="number" step="0.01" name="price" value="{{ $product->price }}" required>
    <input type="number" name="stock" value="{{ $product->stock }}" required>
    <button type="submit">Update</button>
</form>
@endsection
