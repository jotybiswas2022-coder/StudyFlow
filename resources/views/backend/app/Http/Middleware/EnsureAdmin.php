<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Allow only users with is_admin = 1 to reach admin endpoints.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Admin access only. You do not have permission to use this area.',
            ], 403);
        }

        return $next($request);
    }
}
