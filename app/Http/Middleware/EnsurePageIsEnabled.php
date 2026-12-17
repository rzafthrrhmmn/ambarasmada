<?php

namespace App\Http\Middleware;

use App\Services\PageAvailabilityService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePageIsEnabled
{
    public function handle(Request $request, Closure $next, string $pageKey = ''): Response
    {
        $pageKey = $pageKey ?: $request->route('page') ?: $request->route('page_key') ?: '';

        if (blank($pageKey)) {
            return $next($request);
        }

        app(PageAvailabilityService::class)->enforce($request, $pageKey);

        return $next($request);
    }
}
