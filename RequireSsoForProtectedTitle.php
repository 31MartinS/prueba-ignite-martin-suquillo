<?php

namespace App\Http\Middleware;

use App\Models\Title;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireSsoForProtectedTitle
{
    public function handle(Request $request, Closure $next): Response
    {
        $title = $request->route('title');

        if ($title instanceof Title && $title->requires_sso === false) {
            return $next($request);
        }

        $user = $request->user('sanctum');

        if ($user !== null) {
            return $next($request);
        }

        return response()->json([
            'code' => 'SSO_REQUIRED',
            'message' => 'Authentication is required to access this title.',
        ], Response::HTTP_UNAUTHORIZED);
    }
}
