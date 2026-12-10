<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureLmsApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $provided = (string) ($request->header('X-CARE-CLIENT-KEY') ?: $request->header('X-LMS-API-KEY') ?: $request->bearerToken() ?: '');
        $validKeys = array_filter([
            (string) env('CARE_CLIENT_KEY', 'ihi-care-integration-key'),
            (string) env('LMS_API_KEY', ''),
        ]);

        if ($provided === '' || !in_array($provided, $validKeys, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized API client key.',
            ], 401);
        }

        return $next($request);
    }
}
