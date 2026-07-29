<?php
namespace App\Controllers;

use App\Core\Database;
use App\Core\Tenant;
use App\Models\Cliente;
use App\Models\Agendamento;

class ClienteController
{
    public function index(string $slug): void
    {
        Tenant::requireTenant($slug);
        $q = trim(request('q', ''));
        $clientes = $q
            ? Cliente::search($q, ['nome', 'telefone', 'whatsapp', 'email', 'cpf'])
            : Cliente::all('nome ASC', 200);
        view('clientes/index', compact('clientes', 'q'));
    }

    public function form(string $slug, ?string $id = null): void
    {
        Tenant::requireTenant($slug);
        $cliente = $id ? Cliente::find((int)$id) : null;
        if ($id && !$cliente) {
            flash('error', 'Cliente não encontrado.');
            redirect($slug . '/clientes');
        }
        view('clientes/form', compact('cliente'));
    }

    public function salvar(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $id = (int) request('id', 0);

        $data = [
            'nome' => trim(request('nome')),
            'cpf' => request('cpf'),
            'rg' => request('rg'),
            'data_nascimento' => request('data_nascimento') ?: null,
            'telefone' => request('telefone'),
            'whatsapp' => request('whatsapp'),
            'email' => request('email'),
            'instagram' => request('instagram'),
            'cep' => request('cep'),
            'cidade' => request('cidade'),
            'estado' => request('estado'),
            'endereco' => request('endereco'),
            'observacoes' => request('observacoes'),
            'alergias' => request('alergias'),
            'preferencias' => request('preferencias'),
            'ativo' => request('ativo', 1) ? 1 : 0,
        ];

        if (empty($data['nome'])) {
            flash('error', 'Nome é obrigatório.');
            redirect($slug . '/clientes/' . ($id ? $id . '/editar' : 'novo'));
        }

        if (!empty($_FILES['foto']['name'])) {
            $foto = $this->upload($_FILES['foto']);
            if ($foto) $data['foto'] = $foto;
        }

        if ($id) {
            Cliente::update($id, $data);
            audit('atualizar', 'clientes', $id);
            flash('success', 'Cliente atualizado.');
            redirect($slug . '/clientes/' . $id);
        }

        $newId = Cliente::create($data);
        audit('criar', 'clientes', $newId);
        flash('success', 'Cliente cadastrado.');
        redirect($slug . '/clientes/' . $newId);
    }

    public function show(string $slug, string $id): void
    {
        Tenant::requireTenant($slug);
        $cliente = Cliente::find((int)$id);
        if (!$cliente) {
            flash('error', 'Cliente não encontrado.');
            redirect($slug . '/clientes');
        }
        $tab = request('tab', 'dados');
        $historico = Database::fetchAll(
            "SELECT a.*, s.nome as servico_nome, u.nome as funcionario_nome
             FROM agendamentos a
             LEFT JOIN servicos s ON s.id = a.servico_id
             LEFT JOIN usuarios u ON u.id = a.funcionario_id
             WHERE a.empresa_id = ? AND a.cliente_id = ?
             ORDER BY a.data_hora DESC LIMIT 50",
            [Tenant::id(), $id]
        );
        $anexos = Database::fetchAll(
            "SELECT * FROM cliente_anexos WHERE empresa_id = ? AND cliente_id = ? ORDER BY id DESC",
            [Tenant::id(), $id]
        );
        view('clientes/show', compact('cliente', 'tab', 'historico', 'anexos'));
    }

    public function excluir(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $id = (int) request('id');
        if ($id) {
            Cliente::delete($id);
            audit('excluir', 'clientes', $id);
            flash('success', 'Cliente removido.');
        }
        redirect($slug . '/clientes');
    }

    private function upload(array $file): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) return null;
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'jpg');
        $name = 'clientes/' . uniqid('cli_', true) . '.' . $ext;
        $dest = UPLOADS_PATH . '/' . $name;
        return move_uploaded_file($file['tmp_name'], $dest) ? $name : null;
    }
}
