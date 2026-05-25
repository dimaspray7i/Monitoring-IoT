<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\ThrottleRequests;
use Illuminate\Cache\RateLimiter;

class ApiThrottle extends ThrottleRequests
{
    protected $limiter;

    public function __construct(RateLimiter $limiter)
    {
        parent::__construct($limiter);
    }

    /**
     * Resolve request signature.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    protected function resolveRequestSignature($request)
    {
        // Use API token if available, otherwise use IP
        if ($request->has('api_token')) {
            return $request->input('api_token');
        }

        if ($request->bearerToken()) {
            return $request->bearerToken();
        }

        return parent::resolveRequestSignature($request);
    }
}
