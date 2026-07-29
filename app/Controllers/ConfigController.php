<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Security;
use App\Core\Tenant;

class ConfigController
{
    public function index(string $slug): void
    {
        Tenant::requireTenant($slug);
        $empresa = Tenant::get();
        $usuarios = Database::fetchAll(
            "SELECT id, nome, email, telefone, tipo, cargo, ativo, ultimo_acesso FROM usuarios WHERE empresa_id=? AND tipo!='cliente' ORDER BY nome",
            [Tenant::id()]
        );
        $auditoria = Database::fetchAll(
            "SELECT a.*, u.nome as usuario_nome FROM auditoria a
             LEFT JOIN usuarios u ON u.id=a.usuario_id
             WHERE a.empresa_id=? ORDER BY a.id DESC LIMIT 50",
            [Tenant::id()]
        );
        $planos = Database::fetchAll('SELECT * FROM planos WHERE ativo=1 ORDER BY ordem');
        $galeria = Database::fetchAll(
            "SELECT * FROM empresa_galeria WHERE empresa_id=? ORDER BY ordem ASC",
            [Tenant::id()]
        );
        $tab = request('tab', 'empresa');
        view('configuracoes/index', compact('empresa', 'usuarios', 'auditoria', 'planos', 'tab', 'galeria'));
    }

    public function salvarEmpresa(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $data = [
            'nome_salao' => request('nome_salao'),
            'nome_fantasia' => request('nome_fantasia'),
            'slogan' => request('slogan'),
            'sobre' => request('sobre'),
            'razao_social' => request('razao_social'),
            'documento' => request('documento'),
            'telefone' => request('telefone'),
            'whatsapp' => request('whatsapp'),
            'email' => request('email'),
            'cep' => request('cep'),
            'cidade' => request('cidade'),
            'estado' => request('estado'),
            'rua' => request('rua'),
            'numero' => request('numero'),
            'complemento' => request('complemento'),
            'cor_principal' => request('cor_principal', '#6B46C1'),
            'tema' => request('tema', 'claro'),
            'fuso_horario' => request('fuso_horario', 'America/Sao_Paulo'),
            'horario_abertura' => request('horario_abertura'),
            'horario_fechamento' => request('horario_fechamento'),
        ];
        Database::update('empresas', $data, 'id = ?', [Tenant::id()]);
        audit('atualizar', 'empresas', Tenant::id());
        flash('success', 'Dados da empresa atualizados.');
        redirect($slug . '/configuracoes?tab=empresa');
    }

    public function salvarGaleria(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $empresaId = Tenant::id();

        for ($i = 1; $i <= 8; $i++) {
            $titulo = trim(request('titulo_' . $i, ''));
            $remover = request('remover_' . $i);

            if ($remover) {
                $old = Database::fetch(
                    'SELECT * FROM empresa_galeria WHERE empresa_id=? AND ordem=?',
                    [$empresaId, $i]
                );
                if ($old) {
                    $path = UPLOADS_PATH . '/' . $old['arquivo'];
                    if (is_file($path)) @unlink($path);
                    Database::delete('empresa_galeria', 'id=? AND empresa_id=?', [$old['id'], $empresaId]);
                }
                continue;
            }

            if (!empty($_FILES['foto_' . $i]['name']) && $_FILES['foto_' . $i]['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['foto_' . $i];
                if ($file['size'] > MAX_UPLOAD_SIZE) continue;
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
                if (!in_array($mime, ALLOWED_IMAGE_TYPES, true)) continue;

                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'jpg');
                $name = 'galeria/' . $empresaId . '_' . $i . '_' . uniqid() . '.' . $ext;
                $dest = UPLOADS_PATH . '/' . $name;
                if (!is_dir(dirname($dest))) mkdir(dirname($dest), 0755, true);
                if (!move_uploaded_file($file['tmp_name'], $dest)) continue;

                $existente = Database::fetch(
                    'SELECT * FROM empresa_galeria WHERE empresa_id=? AND ordem=?',
                    [$empresaId, $i]
                );
                if ($existente) {
                    $oldPath = UPLOADS_PATH . '/' . $existente['arquivo'];
                    if (is_file($oldPath)) @unlink($oldPath);
                    Database::update('empresa_galeria', [
                        'arquivo' => $name,
                        'titulo' => $titulo ?: null
                    ], 'id=? AND empresa_id=?', [$existente['id'], $empresaId]);
                } else {
                    Database::insert('empresa_galeria', [
                        'empresa_id' => $empresaId,
                        'ordem' => $i,
                        'arquivo' => $name,
                        'titulo' => $titulo ?: null
                    ]);
                }
            } elseif ($titulo !== '') {
                Database::update('empresa_galeria', ['titulo' => $titulo], 'empresa_id=? AND ordem=?', [$empresaId, $i]);
            }
        }

        flash('success', 'Galeria da vitrine atualizada.');
        redirect($slug . '/configuracoes?tab=vitrine');
    }

    public function salvarVitrine(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        Database::update('empresas', [
            'slogan' => request('slogan'),
            'sobre' => request('sobre'),
            'vitrine_eyebrow' => request('vitrine_eyebrow'),
            'vitrine_titulo_agendar' => request('vitrine_titulo_agendar'),
            'vitrine_subtitulo_agendar' => request('vitrine_subtitulo_agendar'),
            'vitrine_btn_guest' => request('vitrine_btn_guest'),
            'vitrine_link_cortes' => request('vitrine_link_cortes'),
            'footer_texto' => request('footer_texto'),
            'instagram' => request('instagram'),
            'facebook' => request('facebook'),
            'tiktok' => request('tiktok'),
            'cor_principal' => request('cor_principal', '#1a1a1a'),
            'mostrar_tab_equipe' => request('mostrar_tab_equipe') ? 1 : 0,
            'whatsapp' => request('whatsapp'),
            'telefone' => request('telefone'),
            'email' => request('email'),
            'horario_abertura' => request('horario_abertura'),
            'horario_fechamento' => request('horario_fechamento'),
        ], 'id = ?', [Tenant::id()]);
        audit('atualizar_vitrine', 'empresas', Tenant::id());
        flash('success', 'Vitrine e rodapé atualizados.');
        redirect($slug . '/configuracoes?tab=vitrine');
    }

    public function salvarUsuario(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $id = (int) request('id', 0);
        $data = [
            'nome' => request('nome'),
            'email' => request('email'),
            'telefone' => request('telefone'),
            'tipo' => request('tipo', 'profissional'),
            'cargo' => request('cargo'),
            'ativo' => request('ativo') ? 1 : 0,
            'permissoes' => json_encode(request('permissoes', [])),
        ];
        if (request('senha')) {
            $data['senha'] = Security::hashPassword(request('senha'));
        }
        if ($id) {
            Database::update('usuarios', $data, 'id=? AND empresa_id=?', [$id, Tenant::id()]);
        } else {
            $data['empresa_id'] = Tenant::id();
            $data['senha'] = $data['senha'] ?? Security::hashPassword('123456');
            $data['usuario'] = explode('@', $data['email'] ?: 'user')[0];
            Database::insert('usuarios', $data);
        }
        flash('success', 'Usuário salvo.');
        redirect($slug . '/configuracoes?tab=usuarios');
    }
}
