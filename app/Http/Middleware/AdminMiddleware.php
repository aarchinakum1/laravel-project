<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Admin must be logged in
        if (
            !$request->session()->has('admin_id') ||
            $request->session()->has('customer_id')
        ) {
            $request->session()->forget('admin_id');
            $request->session()->forget('admin_name');

            return redirect()->route('admin.login')
                ->with('error', 'Please login as an admin first.');
        }

        return $next($request);
    }
}
