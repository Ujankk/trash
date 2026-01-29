<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyAuthentication
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-API-KEY');
        $expectedKey = config('auth.api_key');
        
        // Check if API key is provided
        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'API key is required. Please provide X-API-KEY header.'
            ], 401);
        }
        
        // Check if API key is configured
        if (!$expectedKey) {
            return response()->json([
                'success' => false,
                'message' => 'API key is not configured on server.'
            ], 500);
        }
        
        // Validate API key
        if ($apiKey !== $expectedKey) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid API key.'
            ], 401);
        }

        return $next($request);
    }
}
