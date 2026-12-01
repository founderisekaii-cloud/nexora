<?php

declare(strict_types=1);

namespace Nexora\Services;

use Nexora\Core\Env;
use Nexora\Core\Logger;
use Nexora\Core\Request;

/**
 * Anti-spam & bot verification supporting honeypot, timing trap,
 * Cloudflare Turnstile, and Google reCAPTCHA when configured.
 */
final class TurnstileService
{
    public static function verifyRequest(Request $request): bool
    {
        // 1. Honeypot field (must remain empty)
        $honeypot = trim((string) $request->post('website_url_hp', ''));
        if ($honeypot !== '') {
            Logger::security('Honeypot triggered on form submission', ['ip' => $request->ip()]);
            return false;
        }

        // 2. Minimum render-to-submit time check (blocks instant curl/bot posts when timestamp is provided)
        $ts = $request->post('_form_rendered_at');
        if (is_numeric($ts)) {
            $elapsed = time() - (int) $ts;
            if ($elapsed < 2 && Env::get('APP_ENV', 'production') === 'production') {
                Logger::security('Form submitted suspiciously fast', ['ip' => $request->ip(), 'elapsed' => $elapsed]);
                return false;
            }
        }

        // 3. Optional external CAPTCHA provider
        $provider = strtolower(Env::get('CAPTCHA_PROVIDER', 'none'));
        $secret = Env::get('CAPTCHA_SECRET_KEY', '');
        if ($provider === 'none' || $secret === '') {
            return true;
        }

        if ($provider === 'turnstile') {
            $token = (string) $request->post('cf-turnstile-response', '');
            return self::verifyRemote('https://challenges.cloudflare.com/turnstile/v0/siteverify', $secret, $token, $request->ip());
        }

        if ($provider === 'recaptcha_v2' || $provider === 'recaptcha_v3') {
            $token = (string) $request->post('g-recaptcha-response', '');
            return self::verifyRemote('https://www.google.com/recaptcha/api/siteverify', $secret, $token, $request->ip());
        }

        return true;
    }

    private static function verifyRemote(string $endpoint, string $secret, string $token, string $ip): bool
    {
        if ($token === '') {
            return false;
        }

        $payload = http_build_query([
            'secret' => $secret,
            'response' => $token,
            'remoteip' => $ip,
        ]);

        $ctx = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $payload,
                'timeout' => 5,
            ],
        ]);

        $raw = @file_get_contents($endpoint, false, $ctx);
        if (!is_string($raw)) {
            return false;
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) && !empty($decoded['success']);
    }
}
