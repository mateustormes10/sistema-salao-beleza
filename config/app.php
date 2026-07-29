<?php
/**
 * BellezaPro - Configuração da Aplicação
 */

define('APP_NAME', 'BellezaPro');
define('APP_VERSION', '1.0.0');
define('APP_ENV', 'local'); // local | production
define('APP_DEBUG', true);

// URL base (ajuste conforme seu XAMPP)
define('BASE_PATH', str_replace('\\', '/', dirname(__DIR__)));
define('BASE_URL', '/salao-beleza');

define('ASSETS_URL', BASE_URL . '/public/assets');
define('UPLOADS_URL', BASE_URL . '/public/uploads');
define('UPLOADS_PATH', BASE_PATH . '/public/uploads');

// Segurança
define('SESSION_NAME', 'bellezapro_session');
define('CSRF_TOKEN_NAME', '_csrf_token');
define('PASSWORD_ALGO', PASSWORD_BCRYPT);
define('SESSION_LIFETIME', 7200); // 2 horas
define('RATE_LIMIT_ATTEMPTS', 5);
define('RATE_LIMIT_MINUTES', 15);

// Upload
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp', 'image/gif']);

// Timezone padrão
date_default_timezone_set('America/Sao_Paulo');

// Super Admin
define('SUPER_ADMIN_EMAIL', 'admin@bellezapro.com');
define('SUPER_ADMIN_PASSWORD', 'Admin@123'); // Altere após instalação

// Planos
define('PLANOS', [
    'basico' => [
        'nome' => 'Básico',
        'preco' => 59.90,
        'clientes' => 200,
        'funcionarios' => 3,
        'agendamentos_mes' => 500,
        'armazenamento_mb' => 500,
        'recursos' => ['agenda', 'clientes', 'servicos', 'financeiro_basico']
    ],
    'profissional' => [
        'nome' => 'Profissional',
        'preco' => 99.90,
        'clientes' => 1000,
        'funcionarios' => 15,
        'agendamentos_mes' => 3000,
        'armazenamento_mb' => 2048,
        'recursos' => ['agenda', 'clientes', 'servicos', 'financeiro', 'estoque', 'comissoes', 'relatorios', 'whatsapp']
    ],
    'premium' => [
        'nome' => 'Premium',
        'preco' => 179.90,
        'clientes' => -1, // ilimitado
        'funcionarios' => -1,
        'agendamentos_mes' => -1,
        'armazenamento_mb' => 10240,
        'recursos' => ['all']
    ]
]);
