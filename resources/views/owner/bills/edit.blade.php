@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Bill</h2>

    {{-- Success/Error Messages --}}
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-header">Edit Bill Details</div>
        <div class="card-body">
            <form action="{{ route('owner.bills.update', $bill->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Flat --}}
                <div class="mb-3">
                    <label for="flat_id" class="form-label">Flat</label>
                    <select name="flat_id" id="flat_id" class="form-control" required>
                        <option value="">-- Select Flat --</option>
                        @foreach($flats as $flat)
                        <option value="{{ $flat->id }}" {{ $bill->flat_id == $flat->id ? 'selected' : '' }}>
                            {{ $flat->flat_number }} ({{ $flat->building->name }})
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Bill Category --}}
                <div class="mb-3">
                    <label for="category_id" class="form-label">Bill Category</label>
                    <select name="category_id" id="category_id" class="form-control" required>
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $bill->category_id == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Month --}}
                <div class="mb-3">
                    <label for="month" class="form-label">Month</label>
                    <input type="date" name="month" id="month" class="form-control"
                        value="{{ \Carbon\Carbon::parse($bill->month)->format('Y-m-d') }}" required>
                    <small class="text-muted">Select the first day of the billing month</small>
                </div>

                {{-- Amount --}}
                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" step="0.01" name="amount" id="amount" class="form-control"
                        value="{{ $bill->amount }}" required>
                </div>

                {{-- Paid Amount --}}
                <div class="mb-3">
                    <label for="paid_amount" class="form-label">Paid Amount</label>
                    <input type="number" step="0.01" name="paid_amount" id="paid_amount" class="form-control"
                        value="{{ $bill->paid_amount }}" required>
                </div>

                {{-- Status Display (Read-only) --}}
                <div class="mb-3">
                    <label class="form-label">Current Status</label>
                    <div>
                        <span class="badge {{ $bill->status == 'paid' ? 'bg-success' : 'bg-danger' }}">
                            {{ ucfirst($bill->status) }}
                        </span>
                        @if($bill->status == 'paid')
                        <small class="text-muted">(Paid bills cannot be edited)</small>
                        @endif
                    </div>
                </div>

                {{-- Due Amount Display (Read-only) --}}
                <div class="mb-3">
                    <label class="form-label">Due Amount</label>
                    <input type="text" class="form-control" value="{{ number_format($bill->due_amount, 2) }}" readonly>
                </div>

                {{-- Notes --}}
                <div class="mb-3">
                    <label for="notes" class="form-label">Notes (Optional)</label>
                    <textarea name="notes" id="notes" rows="3" class="form-control">{{ $bill->notes }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"
                        {{ $bill->status == 'paid' ? 'disabled' : '' }}>
                        Update Bill
                    </button>
                    <a href="{{ route('owner.bills.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection