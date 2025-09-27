<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\Flat;
use Illuminate\Support\Facades\Mail;
use App\Mail\BillCreated;
use App\Mail\BillPaid;
use App\Models\BillCategory;
use App\Models\Building;
use App\Models\User;

class BillController extends Controller
{
    public function index()
    {
        $flats = [];
        $categories = [];
        $bills  = [];
        $building = Building::where('owner_id', auth()->id())->first();
        if ($building) {
            $flats = Flat::where('building_id', $building->id)->get();
            $categories = BillCategory::where('owner_id', auth()->id())->get();
            $bills = Bill::whereHas('flat.building', fn($q) => $q->where('owner_id', auth()->id()))
                ->with(['flat', 'category'])
                ->latest()->get();
        }
        return view('owner.bills.index', compact('flats', 'categories', 'bills'));

        // $building = Building::where('owner_id', auth()->id())->first();
        // $flats = Flat::where('building_id', $building->id)->pluck('id');

        // // $flats = Flat::where('owner_id', auth()->id())->pluck('id');
        // $bills = Bill::whereIn('flat_id', $flats)->with('flat')->get();
        // return view('owner.bills.index', compact('bills'));
    }

    public function create()
    {
        $ownerId = auth()->id();
        $flats = Flat::forOwner($ownerId)->get();
        $categories = BillCategory::forOwner($ownerId)->get();

        return view('owner.bills.create', compact('flats', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'flat_id' => 'required|exists:flats,id',
            'category_id' => 'required|exists:bill_categories,id',
            'month' => 'required|date',
            'amount' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0' // Add validation for paid_amount
        ]);

        $paidAmount = $request->paid_amount ?? 0;
        $dueAmount = $request->amount - $paidAmount;
        $status = $dueAmount == 0 ? 'paid' : 'unpaid';

        $bill = Bill::create([
            'flat_id' => $request->flat_id,
            'month' => $request->month,
            'category_id' => $request->category_id,
            'amount' => $request->amount,
            'paid_amount' => $paidAmount,
            'due_amount' => $dueAmount,
            'notes' => $request->notes,
            'status' => $status
        ]);

        $flat = Flat::where('id', $request->flat_id)->first();
        $categorie = BillCategory::where('id', $request->category_id)->first();

        $flat_owner_email = $flat->owner_email;
        // $categary_name    = $categorie->name;
        $total_amount     = $request->amount;
        $paid_amount      = $paidAmount;
        $due_amount       = $dueAmount;
        $date             = $bill->month;
        // Send Email
        Mail::to($flat_owner_email)->send(
            new BillPaid($flat, $categorie, $total_amount, $paid_amount, $due_amount, $date, $status)
        );

        // mail for owner
        if ($status == 'paid') {
            $owner = User::where('id', auth()->id())->first();
            $flat_owner_email = $owner->email;
            // $categary_name    = $categorie->name;
            $total_amount     = $request->amount;
            $paid_amount      = $paidAmount;
            $due_amount       = $dueAmount;
            $date             = $bill->month;
            Mail::to($flat_owner_email)->send(
                new BillPaid($flat, $categorie, $total_amount, $paid_amount, $due_amount, $date, $status)
            );
        }
        return redirect()->route('owner.bills.index')->with('success', 'Bill created successfully.');
    }

    public function update(Request $request, Bill $bill)
    {
        $request->validate([
            'flat_id' => 'required|exists:flats,id',
            'category_id' => 'required|exists:bill_categories,id',
            'month' => 'required|date',
            'amount' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0' // Add validation for paid_amount
        ]);

        // Prevent updating if bill is already paid (optional - you can remove this if you want to allow updates)
        if ($bill->status === 'paid') {
            return redirect()->back()->with('error', 'Cannot update a paid bill.');
        }

        $paidAmount = $request->paid_amount ?? 0;
        $dueAmount = $request->amount - $paidAmount;

        // Ensure paid_amount doesn't exceed amount
        if ($paidAmount > $request->amount) {
            return redirect()->back()->with('error', 'Paid amount cannot exceed total amount.');
        }

        $status = $dueAmount == 0 ? 'paid' : 'unpaid';

        $bill->update([
            'flat_id' => $request->flat_id,
            'category_id' => $request->category_id,
            'month' => $request->month,
            'amount' => $request->amount,
            'paid_amount' => $paidAmount,
            'due_amount' => $dueAmount,
            'status' => $status,
            'notes' => $request->notes,
        ]);


        $flat = Flat::where('id', $request->flat_id)->first();
        $categorie = BillCategory::where('id', $request->category_id)->first();
        if ($status == 'paid') {
            $owner = User::where('id', auth()->id())->first();
            $flat_owner_email = $owner->email;
            // $categary_name    = $categorie->name;
            $total_amount     = $request->amount;
            $paid_amount      = $paidAmount;
            $due_amount       = $dueAmount;
            $date             = $bill->month;
            Mail::to($flat_owner_email)->send(
                new BillPaid($flat, $categorie, $total_amount, $paid_amount, $due_amount, $date, $status)
            );
        }
        return redirect()->route('owner.bills.index')->with('success', 'Bill updated successfully.');
    }
    public function edit(Bill $bill)
    {
        $ownerId = auth()->id();
        $flats = Flat::forOwner($ownerId)->get();
        $categories = BillCategory::forOwner($ownerId)->get();

        return view('owner.bills.edit', compact('bill', 'flats', 'categories'));
    }


    public function destroy(Bill $bill)
    {
        $bill->delete();
        return redirect()->route('owner.bills.index')->with('success', 'bill deleted');
    }
}
