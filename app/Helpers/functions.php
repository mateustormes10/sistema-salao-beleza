<?php
/**
 * BellezaPro - Funções auxiliares globais
 */

use App\Core\Auth;
use App\Core\Database;
use App\Core\Security;
use App\Core\Tenant;

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    return rtrim(ASSETS_URL, '/') . '/' . ltrim($path, '/');
}

function upload_url(string $path): string
{
    if (!$path) return asset('img/placeholder.svg');
    if (str_starts_with($path, 'http')) return $path;
    return rtrim(UPLOADS_URL, '/') . '/' . ltrim($path, '/');
}

function tenant_url(string $path = ''): string
{
    $slug = Tenant::slug();
    return url($slug . '/' . ltrim($path, '/'));
}

function redirect(string $path): void
{
    if (!str_starts_with($path, 'http')) {
        $path = url($path);
    }
    header('Location: ' . $path);
    exit;
}

function view(string $name, array $data = [], ?string $layout = null): void
{
    extract($data);
    $file = BASE_PATH . '/views/' . str_replace('.', '/', $name) . '.php';
    if (!file_exists($file)) {
        throw new RuntimeException("View {$name} não encontrada.");
    }

    // Layout automático para módulos do tenant
    $appViews = ['dashboard','agenda','clientes','servicos','funcionarios','produtos','estoque','fornecedores','financeiro','caixa','comissoes','relatorios','marketing','fidelidade','configuracoes'];
    $root = explode('/', str_replace('.', '/', $name))[0];
    if ($layout === null && in_array($root, $appViews, true)) {
        $layout = 'app';
    }

    if ($layout) {
        ob_start();
        require $file;
        $content = ob_get_clean();
        require BASE_PATH . '/views/layouts/' . $layout . '.php';
        return;
    }

    require $file;
}

function flash(string $key, ?string $message = null)
{
    Auth::startSession();
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $msg = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $msg;
}

function old(string $key, $default = '')
{
    return e($_SESSION['_old'][$key] ?? $default);
}

function store_old(array $data): void
{
    $_SESSION['_old'] = $data;
}

function clear_old(): void
{
    unset($_SESSION['_old']);
}

function money($value): string
{
    return 'R$ ' . number_format((float)$value, 2, ',', '.');
}

function date_br(?string $date, bool $withTime = false): string
{
    if (!$date) return '-';
    $ts = strtotime($date);
    return $withTime ? date('d/m/Y H:i', $ts) : date('d/m/Y', $ts);
}

function status_badge(string $status): string
{
    $map = [
        'agendado' => ['Agendado', 'badge-info'],
        'confirmado' => ['Confirmado', 'badge-success'],
        'em_atendimento' => ['Em atendimento', 'badge-warning'],
        'finalizado' => ['Finalizado', 'badge-primary'],
        'cancelado' => ['Cancelado', 'badge-danger'],
        'faltou' => ['Faltou', 'badge-muted'],
        'remarcado' => ['Remarcado', 'badge-info'],
        'pendente' => ['Pendente', 'badge-warning'],
        'pago' => ['Pago', 'badge-success'],
        'parcial' => ['Parcial', 'badge-info'],
        'ativa' => ['Ativa', 'badge-success'],
        'trial' => ['Trial', 'badge-info'],
        'bloqueada' => ['Bloqueada', 'badge-danger'],
        'aberto' => ['Aberto', 'badge-success'],
        'fechado' => ['Fechado', 'badge-muted'],
    ];
    [$label, $class] = $map[$status] ?? [ucfirst($status), 'badge-muted'];
    return '<span class="badge ' . $class . '">' . e($label) . '</span>';
}

function audit(string $acao, ?string $tabela = null, ?int $registroId = null, $anteriores = null, $novos = null): void
{
    try {
        Database::insert('auditoria', [
            'empresa_id' => Tenant::id() ?? ($_SESSION['empresa_id'] ?? null),
            'usuario_id' => Auth::id(),
            'acao' => $acao,
            'tabela' => $tabela,
            'registro_id' => $registroId,
            'dados_anteriores' => $anteriores ? json_encode($anteriores) : null,
            'dados_novos' => $novos ? json_encode($novos) : null,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500)
        ]);
    } catch (Throwable $e) {
        // silencioso
    }
}

function csrf_field(): string
{
    return Security::csrfField();
}

function verify_csrf(): void
{
    $token = $_POST[CSRF_TOKEN_NAME] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
    if (!Security::verifyCsrf($token)) {
        http_response_code(419);
        flash('error', 'Token de segurança inválido. Tente novamente.');
        redirect($_SERVER['HTTP_REFERER'] ?? '/');
    }
}

function json_response(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function request(string $key, $default = null)
{
    return $_POST[$key] ?? $_GET[$key] ?? $default;
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function avatar_url(?string $foto, string $nome = ''): string
{
    if ($foto) return upload_url($foto);
    $initial = urlencode(mb_substr($nome ?: 'U', 0, 1));
    return "https://ui-avatars.com/api/?name={$initial}&background=6B46C1&color=fff&size=128";
}
