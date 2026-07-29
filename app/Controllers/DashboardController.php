<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Tenant;
use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Produto;

class DashboardController
{
    public function index(string $slug): void
    {
        Tenant::requireTenant($slug);
        $empresaId = Tenant::id();
        $hoje = date('Y-m-d');
        $mesInicio = date('Y-m-01');
        $anoInicio = date('Y-01-01');

        $periodo = request('periodo', 'hoje');

        $kpis = [
            'agendamentos_hoje' => Agendamento::count("DATE(data_hora) = ?", [$hoje]),
            'clientes_mes' => Cliente::count("DATE(created_at) >= ?", [$mesInicio]),
            'total_clientes' => Cliente::count("ativo = 1"),
            'novos_clientes' => Cliente::count("DATE(created_at) = ?", [$hoje]),
            'cancelamentos' => Agendamento::count("DATE(data_hora) = ? AND status = 'cancelado'", [$hoje]),
            'servicos_realizados' => Agendamento::count("DATE(data_hora) = ? AND status = 'finalizado'", [$hoje]),
        ];

        // Financeiro
        $receitaMes = Database::fetch(
            "SELECT COALESCE(SUM(valor),0) as total FROM lancamentos 
             WHERE empresa_id = ? AND tipo = 'receita' AND status = 'pago' AND data_pagamento >= ?",
            [$empresaId, $mesInicio]
        );
        $despesaMes = Database::fetch(
            "SELECT COALESCE(SUM(valor),0) as total FROM lancamentos 
             WHERE empresa_id = ? AND tipo = 'despesa' AND status = 'pago' AND data_pagamento >= ?",
            [$empresaId, $mesInicio]
        );
        $receitaHoje = Database::fetch(
            "SELECT COALESCE(SUM(valor),0) as total FROM lancamentos 
             WHERE empresa_id = ? AND tipo = 'receita' AND status = 'pago' AND data_pagamento = ?",
            [$empresaId, $hoje]
        );
        $receitaAno = Database::fetch(
            "SELECT COALESCE(SUM(valor),0) as total FROM lancamentos 
             WHERE empresa_id = ? AND tipo = 'receita' AND status = 'pago' AND data_pagamento >= ?",
            [$empresaId, $anoInicio]
        );

        $kpis['faturamento'] = (float)$receitaMes['total'];
        $kpis['faturamento_hoje'] = (float)$receitaHoje['total'];
        $kpis['faturamento_ano'] = (float)$receitaAno['total'];
        $kpis['despesas'] = (float)$despesaMes['total'];
        $kpis['lucro'] = $kpis['faturamento'] - $kpis['despesas'];

        $agendaHoje = Agendamento::doDia($hoje);
        $produtosFalta = Produto::emFalta();

        $aniversariantes = Database::fetchAll(
            "SELECT id, nome, foto, data_nascimento, telefone FROM clientes 
             WHERE empresa_id = ? AND ativo = 1
             AND DATE_FORMAT(data_nascimento, '%m-%d') BETWEEN DATE_FORMAT(NOW(), '%m-%d') 
                 AND DATE_FORMAT(DATE_ADD(NOW(), INTERVAL 7 DAY), '%m-%d')
             ORDER BY DATE_FORMAT(data_nascimento, '%m-%d') LIMIT 8",
            [$empresaId]
        );

        $funcionariosTrabalho = Database::fetchAll(
            "SELECT DISTINCT u.id, u.nome, u.foto, u.cargo
             FROM usuarios u
             INNER JOIN agendamentos a ON a.funcionario_id = u.id AND a.empresa_id = u.empresa_id
             WHERE u.empresa_id = ? AND DATE(a.data_hora) = ? AND a.status IN ('agendado','confirmado','em_atendimento')
             LIMIT 8",
            [$empresaId, $hoje]
        );

        $topServicos = Database::fetchAll(
            "SELECT s.nome, COUNT(a.id) as total, COALESCE(SUM(a.valor),0) as receita
             FROM agendamentos a
             INNER JOIN servicos s ON s.id = a.servico_id
             WHERE a.empresa_id = ? AND a.status = 'finalizado' AND DATE(a.data_hora) >= ?
             GROUP BY s.id ORDER BY total DESC LIMIT 5",
            [$empresaId, $mesInicio]
        );

        // Receita últimos 7 dias
        $receita7dias = Database::fetchAll(
            "SELECT DATE(data_pagamento) as dia, SUM(valor) as total
             FROM lancamentos
             WHERE empresa_id = ? AND tipo = 'receita' AND status = 'pago'
             AND data_pagamento >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
             GROUP BY DATE(data_pagamento) ORDER BY dia",
            [$empresaId]
        );

        $notificacoes = Database::fetchAll(
            "SELECT * FROM notificacoes WHERE empresa_id = ? AND (usuario_id IS NULL OR usuario_id = ?)
             ORDER BY created_at DESC LIMIT 8",
            [$empresaId, Auth::id()]
        );

        $novosClientes = Database::fetchAll(
            "SELECT id, nome, foto, created_at FROM clientes WHERE empresa_id = ? ORDER BY created_at DESC LIMIT 5",
            [$empresaId]
        );

        view('dashboard/index', compact(
            'kpis', 'agendaHoje', 'produtosFalta', 'aniversariantes',
            'funcionariosTrabalho', 'topServicos', 'receita7dias',
            'notificacoes', 'novosClientes', 'periodo'
        ));
    }
}
