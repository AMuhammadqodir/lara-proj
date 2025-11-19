@extends('admin.partials.layout')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <h1 class="mt-4">Admin Dashboard</h1>
    <p>Добро пожаловать, {{ auth()->user()->name }}!</p>
</div>
@endsection
