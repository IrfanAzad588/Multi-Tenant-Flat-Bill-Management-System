@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Building</h2>

    <div class="card mt-3">
        <div class="card-body">
            <form action="{{ route('admin.buildings.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Building Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control" value="{{ old('address') }}" required>
                    @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Assign Owner</label>
                    <select name="owner_id" class="form-select" required>
                        <option value="">-- Select Owner --</option>
                        @foreach($owners as $owner)
                        <option value="{{ $owner->id }}">{{ $owner->name }}</option>
                        @endforeach
                    </select>
                    @error('owner_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn btn-success">Save Building</button>
                <a href="{{ route('admin.buildings.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection