<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Customer must be logged in
        if (
            !session()->has('customer_id') ||
            session()->has('admin_id')
        ) {
            session()->forget('customer_id');

            return redirect()->route('customer.login')
                ->with('error', 'Please login as a customer first.');
        }

        return $next($request);
    }
}
