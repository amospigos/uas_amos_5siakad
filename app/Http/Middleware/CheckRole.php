<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!$request->user() || !in_array($request->user()->role, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akses ditolak. Role Anda tidak memiliki izin.',
                    'data' => null,
                ], 403);
            }
            abort(403, 'Akses ditolak. Role Anda tidak memiliki izin.');
        }

        return $next($request);
    }
}
