@extends('layouts.app')
@section('title','Create Flat')
@section('content')
<div class="card">
    <div class="card-body">
        <h4>Create Flat</h4>
        <form action="{{ route('owner.flats.store') }}" method="POST">
            @csrf


            <div class="mb-3">
                <label class="form-label">Building</label>
                <select name="building_id" class="form-select" required>
                    @foreach($buildings as $b)
                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>


            <div class="mb-3">
                <label class="form-label">Flat Number</label>
                <input type="text" name="flat_number" class="form-control" required>
            </div>


            <div class="mb-3">
                <label class="form-label">Owner Name</label>
                <input type="text" name="owner_name" class="form-control">
            </div>


            <div class="mb-3">
                <label class="form-label">Owner Contact</label>
                <input type="text" name="owner_contact" class="form-control">
            </div>


            <div class="mb-3">
                <label class="form-label">Owner Email</label>
                <input type="email" name="owner_email" class="form-control">
            </div>


            <button class="btn btn-primary">Create</button>
        </form>
    </div>
</div>
@endsection