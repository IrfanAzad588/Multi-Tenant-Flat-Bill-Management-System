@extends('layouts.app')

@section('title','Create Bill Category')
@section('content')
<div class="container">
    <h2>Create Bill Category</h2>

    <div class="card mt-3">
        <div class="card-body">
            <form action="{{ route('owner.bill-categories.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input name="name" value="{{ old('name') }}" class="form-control" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <button class="btn btn-success">Save</button>
                <a href="{{ route('owner.bill-categories.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection