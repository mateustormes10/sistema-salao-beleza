<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Security;
use App\Core\Tenant;

class AuthController
{
    public function loginForm(string $slug): void
    {
        // Página pública é a vitrine — login da equipe fica em /equipe
        redirect($slug);
    }

    public function equipeForm(string $slug): void
    {
        Tenant::requireTenant($slug);
        view('auth/equipe', [
            'title' => 'Equipe - ' . Tenant::get()['nome_fantasia'],
            'empresa' => Tenant::get()
        ]);
    }

    public function login(string $slug): void
    {
        verify_csrf();
        $empresa = Tenant::requireTenant($slug);

        $identificador = trim(request('identificador', ''));
        $senha = request('senha', '');
        $tipo = request('tipo', 'funcionario');

        if ($tipo === 'cliente') {
            redirect($slug . '/cliente');
        }

        if (Auth::attempt($identificador, $senha, (int)$empresa['id'], $tipo)) {
            clear_old();
            redirect($slug . '/dashboard');
        }

        store_old(['identificador' => $identificador, 'tipo' => $tipo]);
        redirect($slug . '/equipe');
    }

    public function logout(string $slug): void
    {
        Tenant::requireTenant($slug);
        Auth::logout();
        flash('success', 'Você saiu com segurança.');
        redirect($slug . '/equipe');
    }

    public function recuperarForm(string $slug): void
    {
        Tenant::requireTenant($slug);
        view('auth/recuperar', [
            'title' => 'Recuperar senha',
            'empresa' => Tenant::get()
        ]);
    }

    public function recuperar(string $slug): void
    {
        verify_csrf();
        $empresa = Tenant::requireTenant($slug);
        $email = trim(request('email', ''));

        $user = Database::fetch(
            'SELECT * FROM usuarios WHERE empresa_id = ? AND email = ? AND ativo = 1',
            [$empresa['id'], $email]
        );

        // Sempre mostra sucesso (segurança)
        if ($user) {
            $token = Security::generateToken(16);
            Database::update('usuarios', [
                'token_reset' => $token,
                'token_reset_expira' => date('Y-m-d H:i:s', strtotime('+1 hour'))
            ], 'id = ? AND empresa_id = ?', [$user['id'], $empresa['id']]);

            // Em produção enviaria e-mail. Aqui salvamos log.
            file_put_contents(
                BASE_PATH . '/storage/logs/reset_password.log',
                date('c') . " | {$email} | " . url($slug . '/redefinir/' . $token) . PHP_EOL,
                FILE_APPEND
            );
        }

        flash('success', 'Se o e-mail existir, enviaremos o link de recuperação.');
        redirect($slug . '/equipe');
    }

    public function redefinirForm(string $slug, string $token): void
    {
        $empresa = Tenant::requireTenant($slug);
        $user = Database::fetch(
            "SELECT id FROM usuarios WHERE empresa_id = ? AND token_reset = ? AND token_reset_expira > NOW()",
            [$empresa['id'], $token]
        );
        if (!$user) {
            flash('error', 'Link inválido ou expirado.');
            redirect($slug . '/equipe');
        }
        view('auth/redefinir', [
            'title' => 'Redefinir senha',
            'empresa' => $empresa,
            'token' => $token
        ]);
    }

    public function redefinir(string $slug, string $token): void
    {
        verify_csrf();
        $empresa = Tenant::requireTenant($slug);
        $senha = request('senha', '');
        $confirma = request('senha_confirma', '');

        if (strlen($senha) < 6 || $senha !== $confirma) {
            flash('error', 'Senhas inválidas ou não coincidem.');
            redirect($slug . '/redefinir/' . $token);
        }

        $user = Database::fetch(
            "SELECT id FROM usuarios WHERE empresa_id = ? AND token_reset = ? AND token_reset_expira > NOW()",
            [$empresa['id'], $token]
        );
        if (!$user) {
            flash('error', 'Link inválido ou expirado.');
            redirect($slug . '/equipe');
        }

        Database::update('usuarios', [
            'senha' => Security::hashPassword($senha),
            'token_reset' => null,
            'token_reset_expira' => null
        ], 'id = ? AND empresa_id = ?', [$user['id'], $empresa['id']]);

        flash('success', 'Senha alterada! Faça login.');
        redirect($slug . '/equipe');
    }

    public function entrarGlobal(): void
    {
        view('auth/entrar', ['title' => 'Entrar no sistema']);
    }

    public function entrarGlobalPost(): void
    {
        verify_csrf();
        $slug = Security::slugify(request('empresa', ''));
        $empresa = Tenant::findBySlug($slug);
        if (!$empresa) {
            flash('error', 'Empresa não encontrada.');
            redirect('entrar');
        }
        // Vitrine pública do salão (não área da equipe)
        redirect($empresa['slug']);
    }
}
