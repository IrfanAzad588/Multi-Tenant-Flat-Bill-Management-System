<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Building;
use App\Models\Tenant;
use Illuminate\Support\Facades\Hash;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = User::where('role', 'tenant')->get();
        //  $tenants = Tenant::where('role', 'tenant')->get();
        return view('admin.tenants.index', compact('tenants'));
    }

    public function create()
    {
        $buildings = Building::all();
        return view('admin.tenants.create', compact('buildings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            // 'password' => 'required|min:6',
            'building_id' => 'required|exists:buildings,id'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            // 'password' => Hash::make($request->password),
            'role' => 'tenant'
        ]);
        $tenant = Tenant::create([
            'building_id' => $request->building_id,
            'user_id'    => $user->id,
            // 'role'=>'tenant'
        ]);

        // $tenant->building_id = $request->building_id;
        // $tenant->save();

        return redirect()->route('admin.tenants.index')->with('success', 'Tenant created successfully');
    }
    public function edit(User $tenant)
    {
        // dd("dsafsf");
        $buildings = Building::all();
        return view('admin.tenants.edit', compact('tenant', 'buildings'));
    }

    public function update(Request $request, User $tenant)
    {
        $request->validate([
            'name' => 'required',
            // 'email' => 'required|email|unique:users,email,' . $tenant->user_id,
            'building_id' => 'required|exists:buildings,id'
        ]);

        $tenant->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $tenant_info = Tenant::where('user_id', $tenant->id)->first();
        $tenant_info->update([
            'building_id' => $request->building_id
        ]);

        return redirect()->route('admin.tenants.index')->with('success', 'Tenant updated successfully');
    }
    public function destroy(User $tenant)
    {
        if ($tenant->role !== 'tenant') abort(403);
        $tenant->delete();
        return redirect()->route('admin.tenants.index')->with('success', 'Tenant removed');
    }
}
