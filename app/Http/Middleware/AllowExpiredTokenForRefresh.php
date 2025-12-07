<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\JWTException;

class AllowExpiredTokenForRefresh
{
    public function handle(Request $request, Closure $next)
    {
        try {
            // Tente de valider le token
            JWTAuth::parseToken()->authenticate();
        } catch (TokenExpiredException $e) {
            // Autorise uniquement la route refresh
            if ($request->is('api/auth/refresh')) {
                return $next($request);
            }

            return response()->json(['message' => 'Token expiré'], 401);
        } catch (JWTException $e) {
            return response()->json(['message' => 'Token invalide ou non fourni'], 401);
        }

        return $next($request);
    }
}
