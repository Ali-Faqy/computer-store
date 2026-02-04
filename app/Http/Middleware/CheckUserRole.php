<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserRole
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user || !$user->role || strtolower($user->role->name) !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized: this user is not an admin'
            ], 403);
        }

        return $next($request);
    }
}
