<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PatientMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $极
     */
    public function handle(Request $request, Closure $next): Response
    {
       

        if (Auth::check() && Auth::user()->isPatient()) {
            return $next($request);
        }

        return redirect('/')->with('error', 'Unauthorized access.');
    }
}
