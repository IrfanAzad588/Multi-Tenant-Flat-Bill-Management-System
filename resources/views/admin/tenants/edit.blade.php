@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Tenant</h2>

    <div class="card mt-3">
        <div class="card-body">
            <form action="{{ route('admin.tenants.update', $tenant->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Tenant Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $tenant->name) }}" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Tenant Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $tenant->email) }}" required>
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                @php
                $tenant_building = \App\Models\Tenant::where('user_id', $tenant->id)->with('building')->first();
                @endphp

                <div class="mb-3">
                    <label for="building_id" class="form-label">Assign Building</label>
                    <select name="building_id" class="form-select" required>
                        <option value="">-- Select Building --</option>
                        @foreach($buildings as $building)
                        <option value="{{ $building->id }}"
                            {{ old('building_id', optional($tenant_building->building)->id) == $building->id ? 'selected' : '' }}>
                            {{ $building->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('building_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>


                <button type="submit" class="btn btn-primary">Update Tenant</button>
                <a href="{{ route('admin.tenants.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection