@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Owner</h2>

    <div class="card mt-3">
        <div class="card-body">
            <form action="{{ route('admin.owners.update', $owner->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Owner Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $owner->name) }}" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Owner Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $owner->email) }}" required>
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">New Password (leave blank to keep current)</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter new password">
                    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update Owner</button>
                <a href="{{ route('admin.owners.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection