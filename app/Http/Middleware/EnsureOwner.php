<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use Closure;

class EnsureOwner
{
    public function handle($request, Closure $next)
    {
        $user = $request->user();
        if (!$user) return redirect()->route('login');

        if ($user->role === 'owner') {
            // set a convenient global so controllers can use it
            app()->instance('current_owner_id', $user->id);
        }

        return $next($request);
    }
}
