<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BillCategory;
use Illuminate\Validation\Rule;

class BillCategoryController extends Controller
{
    // list categories for authenticated owner
    public function index()
    {
        $ownerId = auth()->id();
        $categories = BillCategory::forOwner($ownerId)->orderBy('name')->paginate(15);
        return view('owner.bill-categories.index', compact('categories'));
    }

    // show form
    public function create()
    {
        return view('owner.bill-categories.create');
    }

    // store new category
    public function store(Request $request)
    {
        $ownerId = auth()->id();

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                // unique per owner
                Rule::unique('bill_categories')->where(function ($query) use ($ownerId) {
                    return $query->where('owner_id', $ownerId);
                }),
            ],
        ]);

        BillCategory::create([
            'name' => $request->name,
            'owner_id' => $ownerId,
        ]);

        return redirect()->route('owner.bill-categories.index')->with('success', 'Category created.');
    }

    public function edit(BillCategory $billCategory)
    {
        // ensure category belongs to owner
        if ($billCategory->owner_id !== auth()->id()) abort(403);
        return view('owner.bill-categories.edit', ['category' => $billCategory]);
    }

    public function update(Request $request, BillCategory $billCategory)
    {
        if ($billCategory->owner_id !== auth()->id()) abort(403);

        $ownerId = auth()->id();
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('bill_categories')->where(function ($query) use ($ownerId) {
                    return $query->where('owner_id', $ownerId);
                })->ignore($billCategory->id),
            ],
        ]);

        $billCategory->update(['name' => $request->name]);

        return redirect()->route('owner.bill-categories.index')->with('success', 'Category updated.');
    }

    public function destroy(BillCategory $billCategory)
    {
        // dd($billCategory->id);
        if ($billCategory->bills()->exists()) {
            return back()->with('error', 'Cannot delete category with associated bills.');
        }

        $billCategory->delete();
        return redirect()->route('owner.bill-categories.index')->with('success', 'Category deleted.');
    }
}
