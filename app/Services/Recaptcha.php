<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * Google reCAPTCHA in two steps: an invisible v3 score check on every submission and,
 * only when that score looks automated, a v2 "I'm not a robot" checkbox challenge.
 */
class Recaptcha
{
    public const ACTION = 'inquiry';

    private const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    /**
     * Whether the invisible check is configured; without it the form is not protected by reCAPTCHA.
     */
    public function enabled(): bool
    {
        return filled(config('decorron.recaptcha.v3_site_key')) && filled(config('decorron.recaptcha.v3_secret_key'));
    }

    /**
     * Whether a checkbox challenge can be shown when the invisible check fails.
     */
    public function hasChallenge(): bool
    {
        return filled(config('decorron.recaptcha.v2_site_key')) && filled(config('decorron.recaptcha.v2_secret_key'));
    }

    /**
     * Verifies an invisible v3 token: it must be valid, for this form and score above the threshold.
     */
    public function passesInvisibleCheck(?string $token, ?string $ip): bool
    {
        $result = $this->verify((string) config('decorron.recaptcha.v3_secret_key'), $token, $ip);

        return ($result['success'] ?? false) === true
            && ($result['action'] ?? null) === self::ACTION
            && (float) ($result['score'] ?? 0) >= (float) config('decorron.recaptcha.min_score');
    }

    /**
     * Verifies the v2 checkbox response.
     */
    public function passesChallenge(?string $token, ?string $ip): bool
    {
        if (! $this->hasChallenge()) {
            return false;
        }

        $result = $this->verify((string) config('decorron.recaptcha.v2_secret_key'), $token, $ip);

        return ($result['success'] ?? false) === true;
    }

    /**
     * @return array<string, mixed>
     */
    private function verify(string $secret, ?string $token, ?string $ip): array
    {
        if (blank($token)) {
            return [];
        }

        try {
            $response = Http::asForm()->timeout(5)->post(self::VERIFY_URL, array_filter([
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $ip,
            ]));
        } catch (ConnectionException $exception) {
            report($exception);

            return [];
        }

        return (array) $response->json();
    }
}
