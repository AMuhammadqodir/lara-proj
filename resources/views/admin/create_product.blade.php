@extends('admin.dashboard')

@section('title','Add Product')

@section('content')
<h2>Add New Product</h2>
<form action="{{ route('admin.products.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Product Name" required>
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <input type="number" name="stock" placeholder="Stock" required>
    <button type="submit">Save</button>
</form>
@endsection
