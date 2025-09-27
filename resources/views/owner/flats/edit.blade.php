@extends('layouts.app')
@section('title','Edit Flat')
@section('content')
<div class="card">
    <div class="card-body">
        <h4>Edit Flat</h4>
        <form action="{{ route('owner.flats.update', $flat->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Building</label>
                <select name="building_id" class="form-select" required>
                    @foreach($buildings as $b)
                    <option value="{{ $b->id }}" {{ $flat->building_id == $b->id ? 'selected' : '' }}>
                        {{ $b->name }}
                    </option>
                    @endforeach
                </select>
                @error('building_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Flat Number</label>
                <input type="text" name="flat_number" class="form-control" value="{{ old('flat_number', $flat->flat_number) }}" required>
                @error('flat_number') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Owner Name</label>
                <input type="text" name="owner_name" class="form-control" value="{{ old('owner_name', $flat->owner_name) }}">
                @error('owner_name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Owner Contact</label>
                <input type="text" name="owner_contact" class="form-control" value="{{ old('owner_contact', $flat->owner_contact) }}">
                @error('owner_contact') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Owner Email</label>
                <input type="email" name="owner_email" class="form-control" value="{{ old('owner_email', $flat->owner_email) }}">
                @error('owner_email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update Flat</button>
            <a href="{{ route('owner.flats.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection