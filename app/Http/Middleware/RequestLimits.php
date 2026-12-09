<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\ThrottleRequests;

class RequestLimits
{
    public function __construct(private ThrottleRequests $throttle) {}

    public function handle(Request $request, Closure $next)
    {
        return $this->throttle->handle($request, function (Request $request) use ($next) {
            if (! in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
                return $this->throttle->handle($request, $next, 'write-requests');
            }

            return $next($request);
        }, 'web-requests');
    }
}
