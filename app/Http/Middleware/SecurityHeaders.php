<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds security headers. The strict Content-Security-Policy applies to the public
 * site only; the Filament admin (Livewire/Alpine) keeps the default policy.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $isAdmin = $request->is('admin', 'admin/*', 'livewire/*', 'livewire-*/*', 'filament/*');

        if (! $isAdmin) {
            Vite::useCspNonce();
        }

        /** @var Response $response */
        $response = $next($request);

        $response->headers->remove('X-Powered-By');
        if (! headers_sent()) {
            header_remove('X-Powered-By');
        }
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if (! $isAdmin && ! $response->headers->has('Content-Security-Policy')) {
            $response->headers->set('Content-Security-Policy', $this->policy());
        }

        return $response;
    }

    private function policy(): string
    {
        $nonce = Vite::cspNonce();
        $settings = SiteSetting::current();

        $script = ["'self'", "'nonce-{$nonce}'"];
        $connect = ["'self'"];
        $img = ["'self'", 'data:', 'https://i.ytimg.com'];
        $frame = ['https://www.youtube-nocookie.com'];

        if (app()->environment('local') && is_file(public_path('hot'))) {
            $hot = trim((string) file_get_contents(public_path('hot')));
            $script[] = $hot;
            $connect[] = $hot;
            $connect[] = str_replace(['http://', 'https://'], ['ws://', 'wss://'], $hot);
        }

        if ($settings->gtm_id || $settings->ga4_id) {
            $script[] = 'https://www.googletagmanager.com';
            $script[] = 'https://*.googletagmanager.com';
            $connect[] = 'https://*.googletagmanager.com';
            $connect[] = 'https://*.google.com';
            $img[] = 'https://*.google.com';
            $frame[] = 'https://www.googletagmanager.com';
            $connect[] = 'https://*.google-analytics.com';
            $connect[] = 'https://*.analytics.google.com';
            $connect[] = 'https://www.googletagmanager.com';
            $img[] = 'https://*.google-analytics.com';
            $img[] = 'https://www.googletagmanager.com';
        }

        if ($settings->meta_pixel_id) {
            $script[] = 'https://connect.facebook.net';
            $connect[] = 'https://www.facebook.com';
            $img[] = 'https://www.facebook.com';
        }

        if (filled(config('decorron.recaptcha.v3_site_key'))) {
            $script[] = 'https://www.google.com/recaptcha/';
            $script[] = 'https://www.gstatic.com/recaptcha/';
            $frame[] = 'https://www.google.com/recaptcha/';
            $frame[] = 'https://recaptcha.google.com/recaptcha/';
            $connect[] = 'https://www.google.com/recaptcha/';
        }

        $style = ["'self'", "'unsafe-inline'", 'http://127.0.0.1:5173'];

        $font = ["'self'", 'http://127.0.0.1:5173'];

        return implode('; ', [
            "default-src 'self'",
            'script-src '.implode(' ', array_unique($script)),
            'style-src '.implode(' ', $style),
            'img-src '.implode(' ', array_unique($img)),
            'font-src '.implode(' ', $font),
            'connect-src '.implode(' ', array_unique($connect)),
            'frame-src '.implode(' ', array_unique($frame)),
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ]);
    }
}
