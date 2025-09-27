<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Building;
use App\Models\User;

class BuildingController extends Controller
{
    public function index()
    {
        $buildings = Building::with('owner')->get();
        return view('admin.buildings.index', compact('buildings'));
    }

    public function create()
    {
        $owners = User::where('role', 'owner')->get();
        return view('admin.buildings.create', compact('owners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'owner_id' => 'required|exists:users,id'
        ]);

        Building::create($request->only(['name', 'address', 'owner_id']));
        return redirect()->route('admin.buildings.index')->with('success', 'Building created successfully');
    }

    public function edit(Building $building)
    {
        $owners = User::where('role', 'owner')->get();
        return view('admin.buildings.edit', compact('building', 'owners'));
    }

    public function update(Request $request, Building $building)
    {
        $request->validate([
            'name' => 'required',
            'address' => 'required',
            'owner_id' => 'required|exists:users,id'
        ]);

        $building->update($request->only(['name', 'address', 'owner_id']));
        return redirect()->route('admin.buildings.index')->with('success', 'Building updated');
    }

    public function destroy(Building $building)
    {
        $building->delete();
        return redirect()->route('admin.buildings.index')->with('success', 'Building deleted');
    }
}
