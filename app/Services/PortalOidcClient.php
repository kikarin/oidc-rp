<?php

namespace App\Services;

use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class PortalOidcClient
{
    public function discovery(): array
    {
        $issuer = rtrim((string) config('services.portal_sso.issuer'), '/');
        $response = Http::timeout(10)->get($issuer.'/.well-known/openid-configuration');

        if (! $response->ok()) {
            throw new RuntimeException('Gagal memuat OpenID discovery.');
        }

        $payload = $response->json();

        if (! is_array($payload) || empty($payload['authorization_endpoint']) || empty($payload['token_endpoint'])) {
            throw new RuntimeException('Discovery OpenID tidak valid.');
        }

        return $payload;
    }

    public function createPkcePair(): array
    {
        $verifier = rtrim(strtr(base64_encode(random_bytes(64)), '+/', '-_'), '=');
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');

        return [
            'code_verifier' => $verifier,
            'code_challenge' => $challenge,
            'code_challenge_method' => 'S256',
        ];
    }

    public function authorizationUrl(array $discovery, string $redirectUri, string $state, string $nonce, array $pkce): string
    {
        $query = http_build_query([
            'client_id' => config('services.portal_sso.client_id'),
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid profile email',
            'state' => $state,
            'nonce' => $nonce,
            'code_challenge' => $pkce['code_challenge'],
            'code_challenge_method' => $pkce['code_challenge_method'],
        ]);

        return $discovery['authorization_endpoint'].'?'.$query;
    }

    public function exchangeCode(array $discovery, string $code, string $redirectUri, string $codeVerifier): array
    {
        $response = Http::asForm()->timeout(10)->post($discovery['token_endpoint'], [
            'grant_type' => 'authorization_code',
            'client_id' => config('services.portal_sso.client_id'),
            'client_secret' => config('services.portal_sso.client_secret'),
            'redirect_uri' => $redirectUri,
            'code' => $code,
            'code_verifier' => $codeVerifier,
        ]);

        if (! $response->ok()) {
            throw new RuntimeException('Gagal menukar authorization code: '.$response->body());
        }

        $payload = $response->json();

        if (! is_array($payload) || empty($payload['access_token'])) {
            throw new RuntimeException('Respons token tidak valid.');
        }

        return $payload;
    }

    public function userInfo(array $discovery, string $accessToken): array
    {
        $response = Http::withToken($accessToken)
            ->timeout(10)
            ->acceptJson()
            ->get($discovery['userinfo_endpoint']);

        if (! $response->ok()) {
            throw new RuntimeException('Gagal memanggil UserInfo.');
        }

        $payload = $response->json();

        if (! is_array($payload) || empty($payload['sub'])) {
            throw new RuntimeException('UserInfo tidak valid.');
        }

        return $payload;
    }

    /**
     * @param  array<string, mixed>  $discovery
     * @return array<string, mixed>
     */
    public function verifyIdToken(string $jwt, array $discovery, string $nonce): array
    {
        $jwksUri = (string) ($discovery['jwks_uri'] ?? '');
        if ($jwksUri === '') {
            throw new RuntimeException('Discovery tidak menyediakan jwks_uri.');
        }

        $jwks = Http::timeout(10)->get($jwksUri)->throw()->json();
        if (! is_array($jwks)) {
            throw new RuntimeException('JWKS tidak valid.');
        }

        $decoded = (array) JWT::decode($jwt, JWK::parseKeySet($jwks));

        $issuer = rtrim((string) ($discovery['issuer'] ?? ''), '/');
        $clientId = (string) config('services.portal_sso.client_id');

        if (rtrim((string) ($decoded['iss'] ?? ''), '/') !== $issuer) {
            throw new RuntimeException('iss id_token tidak valid.');
        }

        $aud = $decoded['aud'] ?? null;
        $audOk = $aud === $clientId
            || (is_array($aud) && in_array($clientId, $aud, true));

        if (! $audOk) {
            throw new RuntimeException('aud id_token tidak valid.');
        }

        if (($decoded['nonce'] ?? null) !== $nonce) {
            throw new RuntimeException('nonce id_token tidak valid.');
        }

        if (! isset($decoded['exp']) || (int) $decoded['exp'] < time()) {
            throw new RuntimeException('id_token kedaluwarsa.');
        }

        return $decoded;
    }

    public function newState(): string
    {
        return Str::random(40);
    }

    public function endSessionUrl(?string $idTokenHint, string $postLogoutRedirectUri, ?string $state = null): ?string
    {
        try {
            $discovery = $this->discovery();
        } catch (RuntimeException) {
            return null;
        }

        $endpoint = $discovery['end_session_endpoint'] ?? null;

        if (! is_string($endpoint) || $endpoint === '') {
            return null;
        }

        $query = array_filter([
            'id_token_hint' => $idTokenHint ?: null,
            'client_id' => config('services.portal_sso.client_id'),
            'post_logout_redirect_uri' => $postLogoutRedirectUri,
            'state' => $state ?: $this->newState(),
        ], static fn ($value) => $value !== null && $value !== '');

        return $endpoint.'?'.http_build_query($query);
    }
}
