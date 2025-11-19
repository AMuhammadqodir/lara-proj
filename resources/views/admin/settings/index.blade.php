@extends('admin.partials.layout')

@section('title', 'Settings')

@section('content')
    <h2>Store Settings</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card shadow-sm p-4">
        <div class="row">
            <div class="col-md-4">
                @if($setting && $setting->logo)
                    <img src="{{ asset('uploads/images/' . $setting->logo) }}" alt="Logo" width="180" class="mt-2">
                @endif
                <h5>{{ $setting->store_name }}</h5>
                <p class="text-muted">{{ $setting->store_email }}</p>
                <p class="text-muted">{{ $setting->store_phone }}</p>
                <p class="text-muted">{{ $setting->store_address }}</p>
            </div>

            <div class="col-md-5">
                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Store Name</label>
                        <input type="text" name="store_name" class="form-control" value="{{ $setting->store_name ?? '' }}"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Store Email</label>
                        <input type="email" name="store_email" class="form-control"
                            value="{{ $setting->store_email ?? '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Store Phone</label>
                        <input type="text" name="store_phone" class="form-control"
                            value="{{ $setting->store_phone ?? '' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Store Address</label>
                        <textarea name="store_address" class="form-control">{{ $setting->store_address ?? '' }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Logo</label>
                        <input type="file" name="logo" class="form-control">
                        @if($setting && $setting->logo)
                            <img src="{{ asset('uploads/images/' . $setting->logo) }}" alt="Logo" width="120" class="mt-2">
                        @endif
                    </div>
                    <button type="submit" class="btn btn-success">Update Settings</button>
                </form>
            </div>
        </div>
    </div>

@endsection