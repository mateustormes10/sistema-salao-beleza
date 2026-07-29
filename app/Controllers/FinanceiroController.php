<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Tenant;
use App\Models\Lancamento;

class FinanceiroController
{
    public function index(string $slug): void
    {
        Tenant::requireTenant($slug);
        $mes = request('mes', date('Y-m'));
        $inicio = $mes . '-01';
        $fim = date('Y-m-t', strtotime($inicio));

        $lancamentos = Database::fetchAll(
            "SELECT l.*, c.nome as categoria_nome FROM lancamentos l
             LEFT JOIN categorias_financeiras c ON c.id = l.categoria_id
             WHERE l.empresa_id = ? AND (
                (l.data_pagamento BETWEEN ? AND ?) OR (l.data_vencimento BETWEEN ? AND ?)
             ) ORDER BY COALESCE(l.data_pagamento, l.data_vencimento) DESC",
            [Tenant::id(), $inicio, $fim, $inicio, $fim]
        );

        $receitas = Database::fetch(
            "SELECT COALESCE(SUM(valor),0) t FROM lancamentos WHERE empresa_id=? AND tipo='receita' AND status='pago' AND data_pagamento BETWEEN ? AND ?",
            [Tenant::id(), $inicio, $fim]
        );
        $despesas = Database::fetch(
            "SELECT COALESCE(SUM(valor),0) t FROM lancamentos WHERE empresa_id=? AND tipo='despesa' AND status='pago' AND data_pagamento BETWEEN ? AND ?",
            [Tenant::id(), $inicio, $fim]
        );
        $pendentes = Database::fetch(
            "SELECT COALESCE(SUM(valor),0) t FROM lancamentos WHERE empresa_id=? AND status='pendente'",
            [Tenant::id()]
        );

        $categorias = Database::fetchAll('SELECT * FROM categorias_financeiras WHERE empresa_id = ? ORDER BY tipo, nome', [Tenant::id()]);
        $fluxo = Database::fetchAll(
            "SELECT DATE_FORMAT(data_pagamento,'%Y-%m') mes, tipo, SUM(valor) total
             FROM lancamentos WHERE empresa_id=? AND status='pago' AND data_pagamento >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH)
             GROUP BY mes, tipo ORDER BY mes",
            [Tenant::id()]
        );

        view('financeiro/index', [
            'lancamentos' => $lancamentos,
            'receitas' => (float)$receitas['t'],
            'despesas' => (float)$despesas['t'],
            'lucro' => (float)$receitas['t'] - (float)$despesas['t'],
            'pendentes' => (float)$pendentes['t'],
            'categorias' => $categorias,
            'fluxo' => $fluxo,
            'mes' => $mes
        ]);
    }

    public function salvar(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $id = (int) request('id', 0);
        $data = [
            'tipo' => request('tipo', 'despesa'),
            'categoria_id' => request('categoria_id') ?: null,
            'descricao' => trim(request('descricao')),
            'valor' => (float) str_replace(['.', ','], ['', '.'], request('valor', '0')),
            'data_vencimento' => request('data_vencimento') ?: null,
            'data_pagamento' => request('data_pagamento') ?: null,
            'status' => request('status', 'pendente'),
            'forma_pagamento' => request('forma_pagamento', 'dinheiro'),
            'observacoes' => request('observacoes'),
            'created_by' => Auth::id()
        ];
        if ($id) {
            Lancamento::update($id, $data);
            flash('success', 'Lançamento atualizado.');
        } else {
            Lancamento::create($data);
            flash('success', 'Lançamento criado.');
        }
        redirect($slug . '/financeiro');
    }

    public function excluir(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        Lancamento::delete((int) request('id'));
        flash('success', 'Lançamento removido.');
        redirect($slug . '/financeiro');
    }
}
