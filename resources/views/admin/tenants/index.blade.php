@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Tenants</h2>
        <a href="{{ route('admin.tenants.create') }}" class="btn btn-primary">+ Add Tenant</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Building</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tenants as $tenant)
            <tr>
                <td>{{ $tenant->id }}</td>
                <td>{{ $tenant->name }}</td>
                <td>{{ $tenant->email }}</td>
                @php
                $tenant_building = \App\Models\Tenant::where('user_id', $tenant->id)->first();
                @endphp
                <td>{{ $tenant_building->building->name ?? 'N/A' }}</td>
                <td>
  
                    <a href="{{ route('admin.tenants.edit', $tenant->id) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('admin.tenants.destroy', $tenant->id) }}" method="POST" onsubmit="return confirm('Delete this tenant?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger mt-1">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No tenants found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection