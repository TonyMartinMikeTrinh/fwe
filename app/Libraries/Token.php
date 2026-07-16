<?php

namespace App\Libraries;

use CodeIgniter\HTTP\RequestInterface;

/**
 * Minimaler, signierter Token (HMAC-SHA256) – ohne externe JWT-Abhängigkeit.
 * Format: base64url(payload).base64url(signatur). Nur signiert, nicht
 * verschlüsselt: die Payload ist lesbar, aber ohne den Secret nicht fälschbar.
 *
 * WICHTIG: Gateway UND nachrichten-Service müssen denselben Secret verwenden
 * (env "auth.secret", sonst der Default unten) – sonst schlägt die Prüfung fehl.
 */
class Token
{
    private static function secret(): string
    {
        return (string) (env('auth.secret') ?: 'flightmeet-token-secret-2026');
    }

    /** Signiert die Payload; TTL in Sekunden (Default 24h). */
    public static function sign(array $payload, int $ttl = 86400): string
    {
        $payload['exp'] = time() + $ttl;
        $body = self::b64((string) json_encode($payload));
        $sig  = self::b64(hash_hmac('sha256', $body, self::secret(), true));

        return $body . '.' . $sig;
    }

    /** Prüft Signatur + Ablauf; gibt die Payload zurück oder null. */
    public static function verify(?string $token): ?array
    {
        if ($token === null || ! str_contains($token, '.')) {
            return null;
        }
        [$body, $sig] = explode('.', $token, 2);
        $erwartet = self::b64(hash_hmac('sha256', $body, self::secret(), true));
        if (! hash_equals($erwartet, $sig)) {
            return null;
        }
        $payload = json_decode(self::unb64($body), true);
        if (! is_array($payload) || (int) ($payload['exp'] ?? 0) < time()) {
            return null;
        }

        return $payload;
    }

    /** Liest + prüft den Bearer-Token aus dem Authorization-Header (oder null). */
    public static function ausRequest(RequestInterface $request): ?array
    {
        if (! preg_match('/^Bearer\s+(.+)$/i', $request->getHeaderLine('Authorization'), $m)) {
            return null;
        }

        return self::verify(trim($m[1]));
    }

    private static function b64(string $s): string
    {
        return rtrim(strtr(base64_encode($s), '+/', '-_'), '=');
    }

    private static function unb64(string $s): string
    {
        return (string) base64_decode(strtr($s, '-_', '+/'));
    }
}
