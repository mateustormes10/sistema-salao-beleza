<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Security;
use App\Core\Tenant;

/**
 * Portal do cliente: Google / Facebook ou continuar sem login (chat Markey-like)
 */
class ClientePortalController
{
    public function index(string $slug): void
    {
        $empresa = Tenant::requireTenant($slug);
        view('cliente/portal', [
            'title' => 'Agendar — ' . $empresa['nome_fantasia'],
            'empresa' => $empresa
        ]);
    }

    public function oauthStart(string $slug, string $provider): void
    {
        Tenant::requireTenant($slug);
        require_once BASE_PATH . '/config/oauth.php';

        $provider = strtolower($provider);
        if (!in_array($provider, ['google', 'facebook'], true)) {
            flash('error', 'Provedor inválido.');
            redirect($slug . '/cliente');
        }

        $_SESSION['oauth_slug'] = $slug;
        $_SESSION['oauth_provider'] = $provider;
        $_SESSION['oauth_state'] = Security::generateToken(16);

        if (DEMO_OAUTH || ($provider === 'google' && !GOOGLE_CLIENT_ID) || ($provider === 'facebook' && !FACEBOOK_APP_ID)) {
            // Modo demo local (XAMPP sem chaves)
            view('cliente/oauth-demo', [
                'title' => 'Login com ' . ucfirst($provider),
                'empresa' => Tenant::get(),
                'provider' => $provider
            ]);
            return;
        }

        if ($provider === 'google') {
            $url = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
                'client_id' => GOOGLE_CLIENT_ID,
                'redirect_uri' => GOOGLE_REDIRECT_URI,
                'response_type' => 'code',
                'scope' => 'openid email profile',
                'state' => $_SESSION['oauth_state'],
                'access_type' => 'online',
                'prompt' => 'select_account'
            ]);
            header('Location: ' . $url);
            exit;
        }

        $url = 'https://www.facebook.com/v18.0/dialog/oauth?' . http_build_query([
            'client_id' => FACEBOOK_APP_ID,
            'redirect_uri' => FACEBOOK_REDIRECT_URI,
            'state' => $_SESSION['oauth_state'],
            'scope' => 'email,public_profile'
        ]);
        header('Location: ' . $url);
        exit;
    }

    public function oauthDemo(string $slug): void
    {
        verify_csrf();
        require_once BASE_PATH . '/config/oauth.php';
        $empresa = Tenant::requireTenant($slug);

        $provider = request('provider', 'google');
        $nome = trim(request('nome', ''));
        $email = trim(request('email', ''));

        if (strlen($nome) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Informe nome e e-mail válidos.');
            redirect($slug . '/cliente/oauth/' . $provider);
        }

        $oauthId = 'demo_' . md5($provider . $email);
        $this->loginSocial($empresa, $provider, $oauthId, $nome, $email, null);
        redirect($slug . '/agendar');
    }

    public function oauthCallbackGoogle(): void
    {
        $this->handleOAuthCallback('google');
    }

    public function oauthCallbackFacebook(): void
    {
        $this->handleOAuthCallback('facebook');
    }

    private function handleOAuthCallback(string $provider): void
    {
        require_once BASE_PATH . '/config/oauth.php';
        Auth::startSession();

        $slug = $_SESSION['oauth_slug'] ?? null;
        $state = request('state');
        if (!$slug || !$state || !hash_equals($_SESSION['oauth_state'] ?? '', $state)) {
            flash('error', 'Sessão OAuth inválida.');
            redirect('entrar');
        }

        $empresa = Tenant::requireTenant($slug);
        $code = request('code');
        if (!$code) {
            flash('error', 'Login cancelado.');
            redirect($slug . '/cliente');
        }

        try {
            if ($provider === 'google') {
                $token = $this->httpPost('https://oauth2.googleapis.com/token', [
                    'code' => $code,
                    'client_id' => GOOGLE_CLIENT_ID,
                    'client_secret' => GOOGLE_CLIENT_SECRET,
                    'redirect_uri' => GOOGLE_REDIRECT_URI,
                    'grant_type' => 'authorization_code'
                ]);
                $access = $token['access_token'] ?? null;
                $info = $this->httpGet('https://www.googleapis.com/oauth2/v2/userinfo', $access);
                $this->loginSocial($empresa, 'google', (string)$info['id'], $info['name'] ?? 'Cliente', $info['email'] ?? '', $info['picture'] ?? null);
            } else {
                $token = $this->httpPost('https://graph.facebook.com/v18.0/oauth/access_token', [
                    'client_id' => FACEBOOK_APP_ID,
                    'client_secret' => FACEBOOK_APP_SECRET,
                    'redirect_uri' => FACEBOOK_REDIRECT_URI,
                    'code' => $code
                ]);
                $access = $token['access_token'] ?? null;
                $info = $this->httpGet('https://graph.facebook.com/me?fields=id,name,email,picture.type(large)', $access);
                $photo = $info['picture']['data']['url'] ?? null;
                $this->loginSocial($empresa, 'facebook', (string)$info['id'], $info['name'] ?? 'Cliente', $info['email'] ?? '', $photo);
            }
            unset($_SESSION['oauth_state'], $_SESSION['oauth_slug'], $_SESSION['oauth_provider']);
            redirect($slug . '/agendar');
        } catch (\Throwable $e) {
            flash('error', APP_DEBUG ? $e->getMessage() : 'Falha no login social.');
            redirect($slug . '/cliente');
        }
    }

    private function loginSocial(array $empresa, string $provider, string $oauthId, string $nome, string $email, ?string $foto): void
    {
        $cliente = Database::fetch(
            "SELECT * FROM clientes WHERE empresa_id = ? AND oauth_provider = ? AND oauth_id = ?",
            [$empresa['id'], $provider, $oauthId]
        );

        if (!$cliente && $email) {
            $cliente = Database::fetch(
                "SELECT * FROM clientes WHERE empresa_id = ? AND email = ?",
                [$empresa['id'], $email]
            );
            if ($cliente) {
                Database::update('clientes', [
                    'oauth_provider' => $provider,
                    'oauth_id' => $oauthId,
                    'is_guest' => 0
                ], 'id = ? AND empresa_id = ?', [$cliente['id'], $empresa['id']]);
            }
        }

        if (!$cliente) {
            $id = Database::insert('clientes', [
                'empresa_id' => $empresa['id'],
                'nome' => $nome,
                'email' => $email ?: null,
                'foto' => null,
                'oauth_provider' => $provider,
                'oauth_id' => $oauthId,
                'is_guest' => 0,
                'ativo' => 1
            ]);
            $cliente = Database::fetch('SELECT * FROM clientes WHERE id = ? AND empresa_id = ?', [$id, $empresa['id']]);
        }

        $_SESSION['cliente_portal'] = [
            'id' => (int)$cliente['id'],
            'empresa_id' => (int)$empresa['id'],
            'nome' => $cliente['nome'],
            'email' => $cliente['email'],
            'foto' => $cliente['foto'],
            'provider' => $provider,
            'guest' => false
        ];
    }

    public function continuarSemLogin(string $slug): void
    {
        $empresa = Tenant::requireTenant($slug);
        $_SESSION['cliente_portal'] = [
            'id' => null,
            'empresa_id' => (int)$empresa['id'],
            'nome' => null,
            'email' => null,
            'foto' => null,
            'provider' => null,
            'guest' => true
        ];
        redirect($slug . '/agendar');
    }

    public function logout(string $slug): void
    {
        Tenant::requireTenant($slug);
        unset($_SESSION['cliente_portal']);
        flash('success', 'Você saiu.');
        redirect($slug . '/cliente');
    }

    private function httpPost(string $url, array $data): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($data),
            CURLOPT_TIMEOUT => 20
        ]);
        $res = curl_exec($ch);
        if ($res === false) throw new \RuntimeException(curl_error($ch));
        curl_close($ch);
        return json_decode($res, true) ?: [];
    }

    private function httpGet(string $url, ?string $accessToken): array
    {
        $ch = curl_init($url);
        $headers = $accessToken ? ["Authorization: Bearer {$accessToken}"] : [];
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 20
        ]);
        $res = curl_exec($ch);
        if ($res === false) throw new \RuntimeException(curl_error($ch));
        curl_close($ch);
        return json_decode($res, true) ?: [];
    }
}
