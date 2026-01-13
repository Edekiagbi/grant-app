<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class HandleSessionExpiration
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if session has expired
        if (Session::has('expires_at') && Session::get('expires_at') < now()) {
            Session::flush();
            return redirect()->route('login')->with('error', 'Your session has expired. Please log in again.');
        }
        
        return $next($request);
    }
}
