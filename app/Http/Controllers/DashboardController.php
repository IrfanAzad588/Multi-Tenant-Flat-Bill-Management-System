<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.owners.index');
        } elseif ($user->isOwner()) {
            return redirect()->route('owner.flats.index');
        } 
        // elseif ($user->isTenant()) {
        //     return view('tenant.dashboard');
        // }

        abort(403);
    }
}
