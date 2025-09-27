@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h2>Buildings</h2>
        <a href="{{ route('admin.buildings.create') }}" class="btn btn-primary">+ Add Building</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Address</th>
                <th>Owner</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($buildings as $building)
            <tr>
                <td>{{ $building->id }}</td>
                <td>{{ $building->name }}</td>
                <td>{{ $building->address }}</td>
                <td>{{ $building->owner->name }}</td>
                <td>
                    <!-- Edit Button -->
                    <a href="{{ route('admin.buildings.edit', $building->id) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('admin.buildings.destroy', $building->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete building?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger mt-1">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No buildings found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection