@extends('admin.dashboard')

@section('title','Edit User')

@section('content')
<h2>Edit User</h2>
<form method="POST" action="{{ route('admin.users.update',$user->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ $user->name }}" required>
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" name="email" id="email" class="form-control" value="{{ $user->email }}" required>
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
    <div class="mb-3">
        <label for="role" class="form-label">Role</label>
        <select name="role" id="role" class="form-select">
            <option value="user" @if($user->role=='user') selected @endif>User</option>
            <option value="admin" @if($user->role=='admin') selected @endif>Admin</option>
        </select>
    </div><br><br>
    <button type="submit" class="btn btn-secondary w-30 mb-4">Update</button>
</form>
@endsection
