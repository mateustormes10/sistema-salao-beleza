<?php
namespace App\Controllers;

use App\Core\Database;
use App\Core\Tenant;
use App\Models\Servico;

class ServicoController
{
    public function index(string $slug): void
    {
        Tenant::requireTenant($slug);
        $servicos = Servico::all('nome ASC');
        $categorias = Database::fetchAll('SELECT * FROM categorias_servico WHERE empresa_id = ? ORDER BY nome', [Tenant::id()]);
        view('servicos/index', compact('servicos', 'categorias'));
    }

    public function salvar(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $id = (int) request('id', 0);
        $data = [
            'nome' => trim(request('nome')),
            'categoria_id' => request('categoria_id') ?: null,
            'descricao' => request('descricao'),
            'tempo_minutos' => (int) request('tempo_minutos', 60),
            'preco' => (float) str_replace(['.', ','], ['', '.'], request('preco', '0')),
            'cor' => request('cor', '#6B46C1'),
            'comissao_percentual' => request('comissao_percentual') !== '' ? (float) request('comissao_percentual') : null,
            'ativo' => request('ativo') ? 1 : 0,
        ];
        if ($id) {
            Servico::update($id, $data);
            flash('success', 'Serviço atualizado.');
        } else {
            Servico::create($data);
            flash('success', 'Serviço criado.');
        }
        redirect($slug . '/servicos');
    }

    public function excluir(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        Servico::delete((int) request('id'));
        flash('success', 'Serviço removido.');
        redirect($slug . '/servicos');
    }
}
