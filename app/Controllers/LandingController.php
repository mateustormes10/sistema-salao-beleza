<?php
namespace App\Controllers;

use App\Core\Database;
use App\Core\Security;
use App\Models\Empresa;

class LandingController
{
    public function index(): void
    {
        $planos = Database::fetchAll('SELECT * FROM planos WHERE ativo = 1 ORDER BY ordem');
        $depoimentos = Database::fetchAll('SELECT * FROM depoimentos WHERE ativo = 1 ORDER BY ordem');
        $faq = Database::fetchAll('SELECT * FROM faq WHERE ativo = 1 ORDER BY ordem');
        $clientes = Database::fetchAll(
            "SELECT nome_fantasia, nome_salao, cidade, estado, logo, avaliacao, slug 
             FROM empresas WHERE mostrar_landing = 1 AND status IN ('ativa','trial') 
             ORDER BY avaliacao DESC LIMIT 12"
        );

        $stats = [
            'saloes' => (int) (Database::fetch(
                "SELECT COUNT(*) AS c FROM empresas WHERE status IN ('ativa','trial')"
            )['c'] ?? 0),
            'agendamentos' => (int) (Database::fetch('SELECT COUNT(*) AS c FROM agendamentos')['c'] ?? 0),
            'clientes' => (int) (Database::fetch('SELECT COUNT(*) AS c FROM clientes WHERE ativo = 1')['c'] ?? 0),
        ];

        view('landing/index', compact('planos', 'depoimentos', 'faq', 'clientes', 'stats'));
    }

    public function criarEmpresa(): void
    {
        $planos = Database::fetchAll('SELECT * FROM planos WHERE ativo = 1 ORDER BY ordem');
        $planoSelecionado = request('plano', 'profissional');
        view('landing/criar-empresa', compact('planos', 'planoSelecionado'));
    }

    public function salvarEmpresa(): void
    {
        verify_csrf();
        store_old($_POST);

        $nome = trim(request('nome_salao', ''));
        $email = trim(request('email', ''));
        $senha = request('senha', '');
        $planoCodigo = request('plano', 'profissional');

        if (strlen($nome) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 6) {
            flash('error', 'Preencha os campos obrigatórios corretamente (senha mín. 6 caracteres).');
            redirect('criar-empresa');
        }

        $exists = Database::fetch('SELECT id FROM empresas WHERE email = ?', [$email]);
        if ($exists) {
            flash('error', 'Já existe uma empresa com este e-mail.');
            redirect('criar-empresa');
        }

        $slug = Security::slugify(request('nome_fantasia') ?: $nome);
        $baseSlug = $slug;
        $i = 1;
        while (Database::fetch('SELECT id FROM empresas WHERE slug = ?', [$slug])) {
            $slug = $baseSlug . '-' . $i++;
        }

        $plano = Database::fetch('SELECT * FROM planos WHERE codigo = ?', [$planoCodigo]);
        if (!$plano) {
            $plano = Database::fetch("SELECT * FROM planos WHERE codigo = 'profissional'");
        }

        $logoPath = null;
        if (!empty($_FILES['logo']['name'])) {
            $logoPath = $this->uploadImage($_FILES['logo'], 'logos');
        }
        $capaPath = null;
        if (!empty($_FILES['capa']['name'])) {
            $capaPath = $this->uploadImage($_FILES['capa'], 'covers');
        }

        $empresaData = [
            'slug' => $slug,
            'nome_salao' => $nome,
            'nome_fantasia' => request('nome_fantasia') ?: $nome,
            'razao_social' => request('razao_social'),
            'documento' => request('documento'),
            'telefone' => request('telefone'),
            'whatsapp' => request('whatsapp'),
            'email' => $email,
            'cep' => request('cep'),
            'cidade' => request('cidade'),
            'estado' => request('estado'),
            'rua' => request('rua'),
            'numero' => request('numero'),
            'complemento' => request('complemento'),
            'logo' => $logoPath,
            'capa' => $capaPath,
            'cor_principal' => request('cor_principal', '#6B46C1'),
            'plano_id' => $plano['id'],
            'status' => 'trial',
            'trial_ate' => date('Y-m-d', strtotime('+14 days')),
            'dias_uteis' => json_encode([1, 2, 3, 4, 5, 6]),
            'mostrar_landing' => 1
        ];

        $adminData = [
            'nome' => request('admin_nome') ?: $nome,
            'email' => $email,
            'telefone' => request('telefone'),
            'usuario' => explode('@', $email)[0],
            'senha' => Security::hashPassword($senha),
            'email_confirmado' => 0,
            'token_confirmacao' => Security::generateToken(16),
            'ativo' => 1
        ];

        try {
            Empresa::createWithAdmin($empresaData, $adminData);
            clear_old();
            flash('success', 'Empresa criada com sucesso! Faça login para começar.');
            redirect($slug . '/equipe');
        } catch (\Throwable $e) {
            flash('error', APP_DEBUG ? $e->getMessage() : 'Erro ao criar empresa.');
            redirect('criar-empresa');
        }
    }

    private function uploadImage(array $file, string $folder): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > MAX_UPLOAD_SIZE) {
            return null;
        }
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, ALLOWED_IMAGE_TYPES, true)) {
            return null;
        }
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'jpg';
        $name = $folder . '/' . uniqid('img_', true) . '.' . strtolower($ext);
        $dest = UPLOADS_PATH . '/' . $name;
        if (!is_dir(dirname($dest))) {
            mkdir(dirname($dest), 0755, true);
        }
        if (move_uploaded_file($file['tmp_name'], $dest)) {
            return $name;
        }
        return null;
    }
}
