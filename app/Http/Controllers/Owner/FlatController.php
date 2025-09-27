<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Building;
use Illuminate\Http\Request;
use App\Models\Flat;

class FlatController extends Controller
{
    public function index()
    {
        $flats = [];
        $building = Building::where('owner_id', auth()->id())->first();
        if ($building) {
            $flats = Flat::where('building_id', $building->id)->get();
        }

        return view('owner.flats.index', compact('flats'));
    }

    public function create(Request $request)
    {
        $buildings = Building::where('owner_id', auth()->id())->get();
        return view('owner.flats.create', compact('buildings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'flat_number' => 'required|unique:flats,flat_number',
            'owner_name' => 'required'
        ]);

        Flat::create([
            'flat_number' => $request->flat_number,
            'owner_name' => $request->owner_name,
            'owner_contact' => $request->owner_contact,
            'owner_email' => $request->owner_email,
            'building_id' => $request->building_id,
            'owner_id' => auth()->id(),
        ]);

        return redirect()->route('owner.flats.index')->with('success', 'Flat created');
    }

    public function edit(Flat $flat)
    {

        $buildings = Building::where('owner_id', auth()->id())->get(); // Get only owner's buildings
        return view('owner.flats.edit', compact('flat', 'buildings'));
    }

    public function update(Request $request, Flat $flat)
    {


        $request->validate([
            'flat_number' => 'required',
            'owner_name' => 'nullable|string',
            'owner_contact' => 'nullable|string',
            'owner_email' => 'nullable|email',
            'building_id' => 'required|exists:buildings,id'
        ]);

        $flat->update([
            'flat_number' => $request->flat_number,
            'owner_name' => $request->owner_name,
            'owner_contact' => $request->owner_contact,
            'owner_email' => $request->owner_email,
            'building_id' => $request->building_id,
            'owner_id' => auth()->id(),
        ]);

        return redirect()->route('owner.flats.index')->with('success', 'Flat updated successfully');
    }

    public function destroy(Flat $flat)
    {
        $flat->delete();
        return redirect()->route('owner.flats.index')->with('success', 'Flat deleted');
    }
}
