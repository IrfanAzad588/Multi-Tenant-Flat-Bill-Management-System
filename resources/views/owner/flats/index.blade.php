@extends('layouts.app')
@section('title','Flats')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Your Flats</h2>
    <a href="{{ route('owner.flats.create') }}" class="btn btn-primary">Create Flat</a>
</div>


<div class="row">
    @forelse($flats as $flat)
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Flat {{ $flat->flat_number }}</h5>
                <p class="card-text mb-1"><strong>Owner:</strong> {{ $flat->owner_name }}</p>
                <p class="card-text mb-1"><strong>Contact:</strong> {{ $flat->owner_contact }}</p>
                <p class="card-text mb-1"><strong>Email:</strong> {{ $flat->owner_email }}</p>
                <div class="card-actions mt-2">
                    <a href="{{ route('owner.flats.edit', $flat->id) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('owner.flats.destroy', $flat->id) }}" method="POST" onsubmit="return confirm('Delete this flat?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger mt-1">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info">No flats yet. Create one.</div>
    </div>
    @endforelse
</div>


@endsection