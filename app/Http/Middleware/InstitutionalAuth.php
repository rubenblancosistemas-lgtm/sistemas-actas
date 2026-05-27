<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class InstitutionalAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $domain = strtolower(env('INSTITUTIONAL_DOMAIN', '@elalto.gob.bo'));
        
        if (Auth::check() && !str_ends_with(strtolower(Auth::user()->email), $domain)) {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Acceso restringido. Solo se permiten correos institucionales (' . $domain . ').']);
        }
        
        return $next($request);
    }
}
