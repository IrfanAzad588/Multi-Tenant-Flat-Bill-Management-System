@extends('layouts.app')

@section('title','Edit Bill Category')
@section('content')
<div class="container">
    <h2>Edit Bill Category</h2>

    <div class="card mt-3">
        <div class="card-body">
            <form action="{{ route('owner.bill-categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('owner.bill-categories.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection