<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureEmployee
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if (! $user || ($user->role !== 'employee' && $user->role !== 'traffic_enforcer')) {
            abort(403);
        }
        return $next($request);
    }
}
