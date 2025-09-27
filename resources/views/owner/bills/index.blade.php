@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Manage Bills</h2>

    {{-- Success/Error Messages --}}
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Create Bill Form --}}
    <div class="card mb-4">
        <div class="card-header">Create Bill</div>
        <div class="card-body">
            <form action="{{ route('owner.bills.store') }}" method="POST">
                @csrf

                {{-- Flat --}}
                <div class="mb-3">
                    <label for="flat_id" class="form-label">Flat</label>
                    <select name="flat_id" id="flat_id" class="form-control" required>
                        <option value="">-- Select Flat --</option>
                        @foreach($flats as $flat)
                        <option value="{{ $flat->id }}">{{ $flat->flat_number }} ({{ $flat->building->name }})</option>
                        @endforeach
                    </select>
                </div>

                {{-- Bill Category --}}
                <div class="mb-3">
                    <label for="category_id" class="form-label">Bill Category</label>
                    <select name="category_id" id="category_id" class="form-control" required>
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Month --}}
                <div class="mb-3">
                    <label for="month" class="form-label">Month</label>
                    <input type="date" name="month" id="month" class="form-control" required>
                    <small class="text-muted">Select the first day of the billing month</small>
                </div>

                {{-- Amount --}}
                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" step="0.01" name="amount" id="amount" class="form-control" required>
                </div>

                {{-- Paid Amount --}}
                <div class="mb-3">
                    <label for="paid_amount" class="form-label">Paid Amount</label>
                    <input type="number" step="0.01" name="paid_amount" id="paid_amount" class="form-control" required>
                </div>

                {{-- Notes --}}
                <div class="mb-3">
                    <label for="notes" class="form-label">Notes (Optional)</label>
                    <textarea name="notes" id="notes" rows="3" class="form-control"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Create Bill</button>
            </form>
        </div>
    </div>

    {{-- Bills Table --}}
    <div class="card">
        <div class="card-header">Bills List</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Flat</th>
                        <th>Category</th>
                        <th>Month</th>
                        <th>Amount</th>
                        <th>Paid Amount</th>
                        <th>Due Amount</th>
                        <th>Status</th>
                        <th>Notes</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bills as $bill)
                    <tr>
                        <td>{{ $bill->flat->flat_number }}</td>
                        <td>{{ $bill->category->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($bill->month)->format('F Y') }}</td>
                        <td>{{ number_format($bill->amount, 2) }}</td>
                        <td>{{ number_format($bill->paid_amount, 2) }}</td>
                        <td>{{ number_format($bill->due_amount, 2) }}</td>
                        <td>
                            <span class="badge {{ $bill->status == 'paid' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($bill->status) }}
                            </span>
                        </td>
                        <td>{{ $bill->notes }}</td>
                        <td>
                            {{-- You can add edit/delete/pay actions later --}}
                            <a href="{{ route('owner.bills.edit', $bill->id) }}"
                                class="btn btn-sm btn-warning {{ $bill->status == 'paid' ? 'disabled' : '' }}">
                                Edit
                            </a>

                            <form action="{{ route('owner.bills.destroy',$bill->id) }}" method="POST" onsubmit="return confirm('Delete this bill?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">No bills found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection