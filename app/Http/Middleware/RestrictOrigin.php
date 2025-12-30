<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RestrictOrigin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $allowedOrigins = [
            'https://emirroi.com',
        ];
        $origin = $request->headers->get('Origin');
        if (!in_array($origin, $allowedOrigins)) {
            return response()->json(['error' => 'Unauthorized origin'], 403);
        }
        return $next($request);
    }
}
