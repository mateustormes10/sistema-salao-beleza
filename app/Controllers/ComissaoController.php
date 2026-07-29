<?php
namespace App\Controllers;

use App\Core\Database;
use App\Core\Tenant;
use App\Models\Comissao;

class ComissaoController
{
    public function index(string $slug): void
    {
        Tenant::requireTenant($slug);
        $mes = request('mes', date('Y-m'));
        $comissoes = Database::fetchAll(
            "SELECT c.*, u.nome as funcionario_nome, s.nome as servico_nome
             FROM comissoes c
             LEFT JOIN usuarios u ON u.id = c.funcionario_id
             LEFT JOIN servicos s ON s.id = c.servico_id
             WHERE c.empresa_id = ? AND DATE_FORMAT(c.data_referencia,'%Y-%m') = ?
             ORDER BY c.id DESC",
            [Tenant::id(), $mes]
        );
        $porFuncionario = Database::fetchAll(
            "SELECT u.nome, SUM(c.valor_comissao) total, COUNT(*) qtd
             FROM comissoes c INNER JOIN usuarios u ON u.id = c.funcionario_id
             WHERE c.empresa_id = ? AND DATE_FORMAT(c.data_referencia,'%Y-%m') = ? AND c.status != 'cancelada'
             GROUP BY c.funcionario_id ORDER BY total DESC",
            [Tenant::id(), $mes]
        );
        view('comissoes/index', compact('comissoes', 'porFuncionario', 'mes'));
    }

    public function pagar(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        Comissao::update((int) request('id'), [
            'status' => 'paga',
            'pago_em' => date('Y-m-d H:i:s')
        ]);
        flash('success', 'Comissão marcada como paga.');
        redirect($slug . '/comissoes');
    }
}
