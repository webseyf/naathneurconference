<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SeoStagingProtection
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Administrative routes are strictly protected from public search indexing
        if ($request->is('admin*') || $request->is('admin')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow, noarchive');
            return $response;
        }

        // Unrestricted, simplified search indexing for all public pages
        $response->headers->set('X-Robots-Tag', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1');

        return $response;
    }
}
