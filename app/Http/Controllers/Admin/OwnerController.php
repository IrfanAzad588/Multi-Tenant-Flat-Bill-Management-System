<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class OwnerController extends Controller
{
    public function index()
    {
        $owners = User::where('role', 'owner')->get();
        return view('admin.owners.index', compact('owners'));
    }

    public function create()
    {
        return view('admin.owners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'owner'
        ]);

        return redirect()->route('admin.owners.index')->with('success', 'Owner created successfully');
    }

    public function edit(User $owner)
    {
        // Ensure the user is an owner
        if ($owner->role !== 'owner') {
            abort(404);
        }

        return view('admin.owners.edit', compact('owner'));
    }

    public function update(Request $request, User $owner)
    {
        // Ensure the user is an owner
        if ($owner->role !== 'owner') {
            abort(404);
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $owner->id,
            'password' => 'nullable|min:6'
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // Only update password if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $owner->update($updateData);

        return redirect()->route('admin.owners.index')->with('success', 'Owner updated successfully');
    }

    public function destroy(User $owner)
    {
        if ($owner->role !== 'owner') abort(403);
        $owner->delete();
        return redirect()->route('admin.owners.index')->with('success', 'Owner removed');
    }
}
