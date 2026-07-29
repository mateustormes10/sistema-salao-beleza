<?php
namespace App\Controllers;

use App\Core\Tenant;
use App\Models\Fornecedor;

class FornecedorController
{
    public function index(string $slug): void
    {
        Tenant::requireTenant($slug);
        $fornecedores = Fornecedor::all('nome ASC');
        view('fornecedores/index', compact('fornecedores'));
    }

    public function salvar(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $id = (int) request('id', 0);
        $data = [
            'nome' => trim(request('nome')),
            'razao_social' => request('razao_social'),
            'documento' => request('documento'),
            'telefone' => request('telefone'),
            'whatsapp' => request('whatsapp'),
            'email' => request('email'),
            'site' => request('site'),
            'contato' => request('contato'),
            'cidade' => request('cidade'),
            'estado' => request('estado'),
            'endereco' => request('endereco'),
            'observacoes' => request('observacoes'),
            'ativo' => 1,
        ];
        if ($id) {
            Fornecedor::update($id, $data);
            flash('success', 'Fornecedor atualizado.');
        } else {
            Fornecedor::create($data);
            flash('success', 'Fornecedor cadastrado.');
        }
        redirect($slug . '/fornecedores');
    }

    public function excluir(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        Fornecedor::delete((int) request('id'));
        flash('success', 'Fornecedor removido.');
        redirect($slug . '/fornecedores');
    }
}
