@extends('admin.dashboard')

@section('title', 'Профиль администратора')

@section('content')
<div class="card shadow-sm p-4">
    <h4 class="mb-4">👤 Профиль пользовитела</h4>

    <div class="row">
        <div class="col-md-4">
            <img src="{{ Auth::user()->image ? asset('uploads/images/' . Auth::user()->image) : asset('uploads/images/default.png') }}"
                alt="Profile" class="img-fluid rounded-circle mb-3" width="150">
            <h5>{{ Auth::user()->name }}</h5>
            <p class="text-muted">{{ Auth::user()->email }}</p>
            <p class="text-muted">{{ Auth::user()->phone }}</p>
            <p class="text-muted">{{ Auth::user()->address }}</p>
        </div>

        <div class="col-md-8">
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Имя</label>
                    <input type="text" name="name" value="{{ Auth::user()->name }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ Auth::user()->email }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="{{ $user->phone }}" required>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Profile Image</label>
                    <input type="file" name="image" id="image" class="form-control">
                    
                    @if($user->image)
                        <p class="mt-2">Current Image:</p>
                        <img src="{{ asset('uploads/images/'.$user->image) }}" width="100" alt="Profile Image">
                    @endif
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" name="address" id="address" class="form-control" value="{{ $user->address }}" required>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-save me-2"></i> Сохранить изменения
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
