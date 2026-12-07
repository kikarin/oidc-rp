<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\PortalOidcClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OidcController extends Controller
{
    public function __construct(private readonly PortalOidcClient $oidc)
    {
    }

    public function initiate(Request $request): RedirectResponse
    {
        $iss = $request->query('iss');
        $expectedIssuer = rtrim((string) config('services.portal_sso.issuer'), '/');

        if (is_string($iss) && $iss !== '' && rtrim($iss, '/') !== $expectedIssuer) {
            abort(400, 'Issuer tidak cocok.');
        }

        $discovery = $this->oidc->discovery();
        $pkce = $this->oidc->createPkcePair();
        $state = $this->oidc->newState();
        $nonce = $this->oidc->newState();
        $redirectUri = route('oidc.callback', absolute: true);

        $request->session()->put('oidc', [
            'state' => $state,
            'nonce' => $nonce,
            'code_verifier' => $pkce['code_verifier'],
            'discovery' => $discovery,
        ]);

        return redirect()->away(
            $this->oidc->authorizationUrl($discovery, $redirectUri, $state, $nonce, $pkce)
        );
    }

    public function callback(Request $request): RedirectResponse
    {
        $session = $request->session()->get('oidc');

        if (! is_array($session)) {
            return redirect('/')->with('error', 'Sesi OIDC tidak ditemukan. Mulai login lagi.');
        }

        if ($request->query('state') !== ($session['state'] ?? null)) {
            abort(400, 'State tidak cocok.');
        }

        if ($request->filled('error')) {
            $request->session()->forget('oidc');

            return redirect('/')->with(
                'error',
                'Portal menolak login: '.$request->query('error_description', $request->query('error')),
            );
        }

        $code = $request->query('code');

        if (! is_string($code) || $code === '') {
            $request->session()->forget('oidc');

            return redirect('/')->with('error', 'Authorization code tidak ada.');
        }

        $discovery = $session['discovery'];
        $tokens = $this->oidc->exchangeCode(
            $discovery,
            $code,
            route('oidc.callback', absolute: true),
            (string) $session['code_verifier'],
        );

        $idToken = $tokens['id_token'] ?? null;

        if (! is_string($idToken) || $idToken === '') {
            abort(400, 'id_token tidak ada — pastikan scope openid.');
        }

        $claims = $this->oidc->verifyIdToken(
            $idToken,
            $discovery,
            (string) $session['nonce'],
        );

        $userinfo = $this->oidc->userInfo($discovery, (string) $tokens['access_token']);

        if (($userinfo['sub'] ?? null) !== ($claims['sub'] ?? null)) {
            abort(400, 'sub UserInfo tidak selaras dengan id_token.');
        }

        $request->session()->forget('oidc');

        // Portal hanya memberi identitas. Hak akses (role) diambil dari user lokal SIMRS
        // yang dicocokkan lewat PIN pegawai (claim `pin`); email hanya cadangan
        // untuk user yang belum punya PIN.
        $pin = trim((string) ($userinfo['pin'] ?? $claims['pin'] ?? ''));
        $email = strtolower(trim((string) ($userinfo['email'] ?? $claims['email'] ?? '')));

        $localUser = $pin !== ''
            ? User::query()->where('pin', $pin)->first()
            : null;

        if (! $localUser && $email !== '') {
            $localUser = User::query()
                ->whereRaw('lower(email) = ?', [$email])
                // Portal mengirim PIN tapi tidak ketemu: email hanya boleh cocok ke akun tanpa PIN,
                // supaya tidak masuk ke akun yang PIN-nya berbeda.
                ->when($pin !== '', fn ($q) => $q->whereNull('pin'))
                ->first();
        }

        if (! $localUser || ! $localUser->is_active) {
            $who = $pin !== '' ? "PIN {$pin}" : ($email ?: '(tanpa PIN/email)');

            return redirect('/')->with(
                'error',
                "Login wajah berhasil, tetapi akun {$who} belum terdaftar atau nonaktif di SIMRS. Hubungi admin aplikasi.",
            );
        }

        Auth::login($localUser);
        $request->session()->regenerate();
        $request->session()->put('login_method', 'sso');
        $request->session()->put('portal_oidc', [
            'sub' => $userinfo['sub'],
            'access_token' => $tokens['access_token'],
            'id_token' => $idToken,
            'profile' => $userinfo,
            'claims' => $claims,
        ]);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $session = $request->session()->get('portal_oidc');
        $idToken = is_array($session) ? ($session['id_token'] ?? null) : null;

        $request->session()->forget(['portal_oidc', 'oidc']);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Login biasa (password): cukup logout lokal, tidak perlu ke Portal.
        if (! is_string($idToken) || $idToken === '') {
            return redirect('/')->with('status', 'Anda sudah logout.');
        }

        $endSessionUrl = $this->oidc->endSessionUrl(
            is_string($idToken) ? $idToken : null,
            url('/'),
        );

        if ($endSessionUrl === null) {
            return redirect('/')->with('status', 'Anda sudah logout dari aplikasi demo.');
        }

        return redirect()->away($endSessionUrl);
    }
}
