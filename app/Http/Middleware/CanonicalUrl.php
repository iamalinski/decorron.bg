<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Enforces one canonical URL form with 301 redirects:
 * https + non-www host (production), lowercase paths and no trailing slash.
 */
class CanonicalUrl
{
    /** @var list<string> */
    private const EXCLUDED_PREFIXES = ['admin', 'livewire', 'filament', 'storage', 'build', 'up'];

    public function handle(Request $request, Closure $next): Response
    {
        // Per-request page meta (SeoService / SchemaService) must never leak between requests
        // when the application instance is reused (tests, long-running workers).
        app()->forgetScopedInstances();

        if (! in_array($request->method(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        $path = $request->getPathInfo();
        $firstSegment = strtolower((string) $request->segment(1));
        $excluded = in_array($firstSegment, self::EXCLUDED_PREFIXES, true);

        $scheme = $request->getScheme();
        $host = $request->getHost();
        $redirect = false;

        if (config('decorron.force_canonical')) {
            $canonicalHost = parse_url(config('decorron.public_url'), PHP_URL_HOST) ?: $host;
            if ($scheme !== 'https') {
                $scheme = 'https';
                $redirect = true;
            }
            if ($host !== $canonicalHost && preg_replace('/^www\./', '', $host) === $canonicalHost) {
                $host = $canonicalHost;
                $redirect = true;
            }
        }

        if (! $excluded) {
            if ($path !== '/' && str_ends_with($path, '/')) {
                $path = rtrim($path, '/') ?: '/';
                $redirect = true;
            }

            $decoded = rawurldecode($path);
            if ($decoded !== mb_strtolower($decoded)) {
                $path = mb_strtolower($decoded);
                $redirect = true;
            }
        }

        if ($redirect) {
            $query = $request->getQueryString();
            $port = $request->getPort();
            $portPart = (! config('decorron.force_canonical') && ! in_array($port, [80, 443], true)) ? ':'.$port : '';

            return redirect()->to($scheme.'://'.$host.$portPart.$request->getBaseUrl().$path.($query ? '?'.$query : ''), 301);
        }

        return $next($request);
    }
}
