<?php
namespace App\Controllers;

use App\Core\Database;
use App\Core\Tenant;

class FidelidadeController
{
    public function index(string $slug): void
    {
        Tenant::requireTenant($slug);
        $regra = Database::fetch('SELECT * FROM fidelidade_regras WHERE empresa_id=?', [Tenant::id()]);
        $cupons = Database::fetchAll('SELECT * FROM cupons_empresa WHERE empresa_id=? ORDER BY id DESC', [Tenant::id()]);
        $topClientes = Database::fetchAll(
            "SELECT nome, pontos_fidelidade, total_gasto FROM clientes WHERE empresa_id=? AND ativo=1 ORDER BY pontos_fidelidade DESC LIMIT 20",
            [Tenant::id()]
        );
        view('fidelidade/index', compact('regra', 'cupons', 'topClientes'));
    }

    public function salvar(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $acao = request('acao');
        if ($acao === 'regra') {
            Database::query(
                "UPDATE fidelidade_regras SET pontos_por_real=?, cashback_percentual=?, ativo=? WHERE empresa_id=?",
                [(float)request('pontos_por_real', 1), (float)request('cashback_percentual', 0), request('ativo') ? 1 : 0, Tenant::id()]
            );
            flash('success', 'Regras atualizadas.');
        } elseif ($acao === 'cupom') {
            Database::insert('cupons_empresa', [
                'empresa_id' => Tenant::id(),
                'codigo' => strtoupper(request('codigo')),
                'descricao' => request('descricao'),
                'tipo' => request('tipo', 'percentual'),
                'valor' => (float) request('valor'),
                'usos_maximos' => request('usos_maximos') ?: null,
                'valido_ate' => request('valido_ate') ?: null,
                'ativo' => 1
            ]);
            flash('success', 'Cupom criado.');
        }
        redirect($slug . '/fidelidade');
    }
}
