<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class PaymentSecurityMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Allow GET requests to payment pages without rate limiting
        if ($request->isMethod('GET') && $request->routeIs('payment.*')) {
            return $next($request);
        }
        
        // Rate limiting for payment attempts (only for POST requests)
        if ($request->isMethod('POST')) {
            $key = 'payment_attempts:' . $request->ip();
            
            try {
                if (RateLimiter::tooManyAttempts($key, 5)) {
                    return redirect()->back()->with('error', 'Terlalu banyak percobaan pembayaran. Silakan coba lagi nanti.');
                }
                
                RateLimiter::hit($key, 300); // 5 minutes
            } catch (\Exception $e) {
                // If rate limiting fails, continue without it
                \Log::warning('Rate limiting failed: ' . $e->getMessage());
            }
        }
        
        return $next($request);
    }
}
