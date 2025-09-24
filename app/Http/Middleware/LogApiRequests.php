<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogApiRequests
{
    public function handle(Request $request, Closure $next)
    {
        Log::info('API Request: '.$request->method().' '.$request->fullUrl(), [
            'user_id' => $request->user()?->id,
            'payload' => $request->all()
        ]);

        return $next($request);
    }
}
