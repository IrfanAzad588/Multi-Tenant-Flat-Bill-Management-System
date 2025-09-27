@extends('layouts.app')
@section('title','Create Bill')
@section('content')
<div class="card">
    <div class="card-body">
        <h4>Create Bill</h4>
        <form action="{{ route('owner.bills.store') }}" method="POST">
            @csrf


            <div class="mb-3">
                <label class="form-label">Flat</label>
                <select name="flat_id" class="form-select" required>
                    @foreach($flats as $f)
                    <option value="{{ $f->id }}">{{ $f->flat_number }} — {{ $f->owner_name }}</option>
                    @endforeach
                </select>
            </div>


            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>


            <div class="mb-3">
                <label class="form-label">Month</label>
                <input type="month" name="month" class="form-control" required>
            </div>


            <div class="mb-3">
                <label class="form-label">Amount</label>
                <input type="number" name="amount" step="0.01" class="form-control" required>
            </div>


            <div class="mb-3">
                <label class="form-label">Notes (optional)</label>
                <textarea name="notes" class="form-control" rows="3"></textarea>
            </div>
        </form>
    </div>
</div>