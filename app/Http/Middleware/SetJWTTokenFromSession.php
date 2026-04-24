<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetJWTTokenFromSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = session('jwt_token');

        if ($token) {
            // Set token ke header Authorization sehingga guard('api') bisa membacanya
            $request->headers->set('Authorization', 'Bearer ' . $token);
        }

        return $next($request);
    }
}