<?php

namespace App\Http\Middleware;

use Closure;
use App\RoleEnum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role === RoleEnum::Admin) {
            return $next($request);
        }

        return response()->json([
            'message' => 'Accès interdit. Cette action nécessite des privilèges de superviseur.'
        ], 403);
    }
}