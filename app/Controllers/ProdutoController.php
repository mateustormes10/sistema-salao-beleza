<?php
namespace App\Controllers;

use App\Core\Tenant;
use App\Models\Produto;
use App\Models\Fornecedor;

class ProdutoController
{
    public function index(string $slug): void
    {
        Tenant::requireTenant($slug);
        $q = trim(request('q', ''));
        $produtos = $q ? Produto::search($q, ['nome', 'codigo', 'codigo_barras', 'marca']) : Produto::all('nome ASC');
        $fornecedores = Fornecedor::all('nome ASC');
        view('produtos/index', compact('produtos', 'fornecedores', 'q'));
    }

    public function salvar(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $id = (int) request('id', 0);
        $data = [
            'nome' => trim(request('nome')),
            'codigo' => request('codigo'),
            'codigo_barras' => request('codigo_barras'),
            'marca' => request('marca'),
            'fornecedor_id' => request('fornecedor_id') ?: null,
            'preco_compra' => (float) str_replace(['.', ','], ['', '.'], request('preco_compra', '0')),
            'preco_venda' => (float) str_replace(['.', ','], ['', '.'], request('preco_venda', '0')),
            'estoque_minimo' => (int) request('estoque_minimo', 5),
            'quantidade' => (int) request('quantidade', 0),
            'validade' => request('validade') ?: null,
            'localizacao' => request('localizacao'),
            'observacoes' => request('observacoes'),
            'ativo' => request('ativo') ? 1 : 0,
        ];
        if ($id) {
            Produto::update($id, $data);
            flash('success', 'Produto atualizado.');
        } else {
            Produto::create($data);
            flash('success', 'Produto cadastrado.');
        }
        redirect($slug . '/produtos');
    }

    public function excluir(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        Produto::delete((int) request('id'));
        flash('success', 'Produto removido.');
        redirect($slug . '/produtos');
    }
}
