<?php
namespace App\Core;

class Auth
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_set_cookie_params([
                'lifetime' => SESSION_LIFETIME,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
            session_start();
        }
    }

    public static function attempt(string $identificador, string $senha, int $empresaId, ?string $tipo = null): bool
    {
        if (self::isRateLimited($identificador)) {
            flash('error', 'Muitas tentativas. Aguarde alguns minutos.');
            return false;
        }

        $sql = "SELECT * FROM usuarios 
                WHERE empresa_id = ? 
                AND ativo = 1 
                AND (email = ? OR telefone = ? OR usuario = ?)";
        $params = [$empresaId, $identificador, $identificador, $identificador];

        if ($tipo) {
            if ($tipo === 'admin') {
                $sql .= " AND tipo IN ('admin','gerente')";
            } elseif ($tipo === 'funcionario') {
                $sql .= " AND tipo NOT IN ('cliente')";
            } elseif ($tipo === 'cliente') {
                $sql .= " AND tipo = 'cliente'";
            }
        }

        $user = Database::fetch($sql . ' LIMIT 1', $params);

        self::logAttempt($identificador, $user && password_verify($senha, $user['senha']));

        if (!$user || !password_verify($senha, $user['senha'])) {
            flash('error', 'Credenciais inválidas.');
            return false;
        }

        Database::update('usuarios', ['ultimo_acesso' => date('Y-m-d H:i:s')], 'id = ?', [$user['id']]);

        unset($user['senha']);
        $_SESSION['user'] = $user;
        $_SESSION['empresa_id'] = $empresaId;
        $_SESSION['login_at'] = time();

        audit('login', 'usuarios', $user['id']);

        return true;
    }

    public static function attemptSuperAdmin(string $email, string $senha): bool
    {
        $admin = Database::fetch('SELECT * FROM super_admins WHERE email = ? AND ativo = 1', [$email]);
        if (!$admin || !password_verify($senha, $admin['senha'])) {
            flash('error', 'Credenciais inválidas.');
            return false;
        }
        unset($admin['senha']);
        $_SESSION['super_admin'] = $admin;
        return true;
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function superAdmin(): ?array
    {
        return $_SESSION['super_admin'] ?? null;
    }

    public static function check(): bool
    {
        if (!isset($_SESSION['user'], $_SESSION['empresa_id'])) {
            return false;
        }
        // Isolamento: usuário só pode estar na sua empresa
        if (Tenant::id() && (int)$_SESSION['empresa_id'] !== (int)Tenant::id()) {
            self::logout();
            return false;
        }
        if (isset($_SESSION['login_at']) && (time() - $_SESSION['login_at']) > SESSION_LIFETIME) {
            self::logout();
            return false;
        }
        return true;
    }

    public static function checkSuper(): bool
    {
        return isset($_SESSION['super_admin']);
    }

    public static function id(): ?int
    {
        return $_SESSION['user']['id'] ?? null;
    }

    public static function logout(): void
    {
        if (isset($_SESSION['user'])) {
            audit('logout', 'usuarios', $_SESSION['user']['id'] ?? null);
        }
        unset($_SESSION['user'], $_SESSION['empresa_id'], $_SESSION['login_at']);
    }

    public static function logoutSuper(): void
    {
        unset($_SESSION['super_admin']);
    }

    public static function hasPermission(string $perm): bool
    {
        $user = self::user();
        if (!$user) return false;
        if ($user['tipo'] === 'admin') return true;

        $permissoes = $user['permissoes'];
        if (is_string($permissoes)) {
            $permissoes = json_decode($permissoes, true) ?: [];
        }
        return in_array($perm, $permissoes ?? [], true) || in_array('all', $permissoes ?? [], true);
    }

    private static function isRateLimited(string $identificador): bool
    {
        $since = date('Y-m-d H:i:s', strtotime('-' . RATE_LIMIT_MINUTES . ' minutes'));
        $row = Database::fetch(
            "SELECT COUNT(*) as total FROM login_attempts 
             WHERE identificador = ? AND sucesso = 0 AND created_at >= ?",
            [$identificador, $since]
        );
        return ($row['total'] ?? 0) >= RATE_LIMIT_ATTEMPTS;
    }

    private static function logAttempt(string $identificador, bool $sucesso): void
    {
        Database::insert('login_attempts', [
            'identificador' => $identificador,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            'sucesso' => $sucesso ? 1 : 0
        ]);
    }
}
