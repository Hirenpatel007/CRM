<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ActivityLogger
{
    protected $excludedRoutes = [
        'dashboard/chart-data',
        'dashboard/search',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            auth()->check()
            && $request->isMethod('POST')
            || $request->isMethod('PUT')
            || $request->isMethod('PATCH')
            || $request->isMethod('DELETE')
        ) {
            $routeName = $request->route()?->getName();

            if (!in_array($routeName, $this->excludedRoutes)) {
                // Activity is logged within individual controllers
                // This middleware can be used for additional global logging if needed
            }
        }

        return $response;
    }
}