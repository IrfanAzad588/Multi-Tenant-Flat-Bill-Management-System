@extends('layouts.app')

@section('title','Bill Categories')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Bill Categories</h2>
        <a href="{{ route('owner.bill-categories.create') }}" class="btn btn-primary">+ New Category</a>
    </div>

    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>
                    <a href="{{ route('owner.bill-categories.edit', $category->id) }}" class="btn btn-sm btn-primary">Edit</a>

                    <form action="{{ route('owner.bill-categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete category?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger my-1">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">No categories yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">{{ $categories->links() }}</div>
</div>
@endsection