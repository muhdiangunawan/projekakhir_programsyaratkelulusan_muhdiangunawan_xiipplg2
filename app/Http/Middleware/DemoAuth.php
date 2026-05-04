<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoAuth
{
    /**
     * Simple demo auth (session-based).
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('demo_authed') === true) {
            return $next($request);
        }

        return redirect()->route('login');
    }
}

