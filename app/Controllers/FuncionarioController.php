<?php
namespace App\Controllers;

use App\Core\Security;
use App\Core\Tenant;
use App\Models\Funcionario;

class FuncionarioController
{
    public function index(string $slug): void
    {
        Tenant::requireTenant($slug);
        $funcionarios = Funcionario::profissionais();
        view('funcionarios/index', compact('funcionarios'));
    }

    public function form(string $slug, ?string $id = null): void
    {
        Tenant::requireTenant($slug);
        $funcionario = $id ? Funcionario::find((int)$id) : null;
        view('funcionarios/form', compact('funcionario'));
    }

    public function salvar(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $id = (int) request('id', 0);
        $data = [
            'nome' => trim(request('nome')),
            'email' => request('email'),
            'telefone' => request('telefone'),
            'cpf' => request('cpf'),
            'cargo' => request('cargo'),
            'tipo' => request('tipo', 'profissional'),
            'data_admissao' => request('data_admissao') ?: null,
            'salario' => (float) str_replace(['.', ','], ['', '.'], request('salario', '0')),
            'comissao_percentual' => (float) request('comissao_percentual', 0),
            'especialidades' => request('especialidades'),
            'ativo' => request('ativo') ? 1 : 0,
        ];

        if (!empty(request('senha'))) {
            $data['senha'] = Security::hashPassword(request('senha'));
        } elseif (!$id) {
            $data['senha'] = Security::hashPassword('123456');
            $data['usuario'] = strtolower(preg_replace('/\s+/', '.', $data['nome']));
        }

        if ($id) {
            Funcionario::update($id, $data);
            flash('success', 'Funcionário atualizado.');
        } else {
            Funcionario::create($data);
            flash('success', 'Funcionário cadastrado. Senha inicial: 123456');
        }
        redirect($slug . '/funcionarios');
    }

    public function excluir(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        Funcionario::update((int) request('id'), ['ativo' => 0]);
        flash('success', 'Funcionário desativado.');
        redirect($slug . '/funcionarios');
    }
}
