@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add New Owner</h2>

    <div class="card mt-3">
        <div class="card-body">
            <form action="{{ route('admin.owners.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Owner Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Owner Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Owner Password</label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn btn-success">Save Owner</button>
                <a href="{{ route('admin.owners.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
