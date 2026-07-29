<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Tenant;

class RelatorioController
{
    public function index(string $slug): void
    {
        Tenant::requireTenant($slug);
        view('relatorios/index');
    }

    public function gerar(string $slug): void
    {
        Tenant::requireTenant($slug);
        $tipo = request('tipo', 'clientes');
        $inicio = request('inicio', date('Y-m-01'));
        $fim = request('fim', date('Y-m-d'));
        $formato = request('formato', 'html');
        $empresaId = Tenant::id();

        $dados = [];
        $titulo = '';

        switch ($tipo) {
            case 'clientes':
                $titulo = 'Relatório de Clientes';
                $dados = Database::fetchAll("SELECT nome, telefone, email, cidade, total_gasto, pontos_fidelidade, ultima_visita FROM clientes WHERE empresa_id=? AND ativo=1 ORDER BY nome", [$empresaId]);
                break;
            case 'financeiro':
                $titulo = 'Relatório Financeiro';
                $dados = Database::fetchAll("SELECT tipo, descricao, valor, data_pagamento, status, forma_pagamento FROM lancamentos WHERE empresa_id=? AND COALESCE(data_pagamento,data_vencimento) BETWEEN ? AND ? ORDER BY data_pagamento", [$empresaId, $inicio, $fim]);
                break;
            case 'agenda':
                $titulo = 'Relatório de Agenda';
                $dados = Database::fetchAll(
                    "SELECT a.data_hora, c.nome cliente, s.nome servico, u.nome funcionario, a.valor, a.status
                     FROM agendamentos a
                     LEFT JOIN clientes c ON c.id=a.cliente_id
                     LEFT JOIN servicos s ON s.id=a.servico_id
                     LEFT JOIN usuarios u ON u.id=a.funcionario_id
                     WHERE a.empresa_id=? AND DATE(a.data_hora) BETWEEN ? AND ? ORDER BY a.data_hora",
                    [$empresaId, $inicio, $fim]
                );
                break;
            case 'comissoes':
                $titulo = 'Relatório de Comissões';
                $dados = Database::fetchAll(
                    "SELECT u.nome funcionario, c.valor_servico, c.percentual, c.valor_comissao, c.status, c.data_referencia
                     FROM comissoes c INNER JOIN usuarios u ON u.id=c.funcionario_id
                     WHERE c.empresa_id=? AND c.data_referencia BETWEEN ? AND ?",
                    [$empresaId, $inicio, $fim]
                );
                break;
            case 'estoque':
                $titulo = 'Relatório de Estoque';
                $dados = Database::fetchAll("SELECT nome, codigo, quantidade, estoque_minimo, preco_venda, validade FROM produtos WHERE empresa_id=? AND ativo=1 ORDER BY nome", [$empresaId]);
                break;
            case 'aniversariantes':
                $titulo = 'Aniversariantes do Mês';
                $dados = Database::fetchAll("SELECT nome, telefone, whatsapp, data_nascimento FROM clientes WHERE empresa_id=? AND MONTH(data_nascimento)=MONTH(CURDATE()) AND ativo=1 ORDER BY DAY(data_nascimento)", [$empresaId]);
                break;
            case 'ranking_servicos':
                $titulo = 'Ranking de Serviços';
                $dados = Database::fetchAll(
                    "SELECT s.nome, COUNT(a.id) quantidade, SUM(a.valor) receita
                     FROM agendamentos a INNER JOIN servicos s ON s.id=a.servico_id
                     WHERE a.empresa_id=? AND a.status='finalizado' AND DATE(a.data_hora) BETWEEN ? AND ?
                     GROUP BY s.id ORDER BY quantidade DESC",
                    [$empresaId, $inicio, $fim]
                );
                break;
            case 'ranking_funcionarios':
                $titulo = 'Ranking de Funcionários';
                $dados = Database::fetchAll(
                    "SELECT u.nome, COUNT(a.id) atendimentos, SUM(a.valor) receita
                     FROM agendamentos a INNER JOIN usuarios u ON u.id=a.funcionario_id
                     WHERE a.empresa_id=? AND a.status='finalizado' AND DATE(a.data_hora) BETWEEN ? AND ?
                     GROUP BY u.id ORDER BY receita DESC",
                    [$empresaId, $inicio, $fim]
                );
                break;
            default:
                $titulo = 'Relatório';
        }

        if ($formato === 'csv') {
            $this->exportCsv($titulo, $dados);
            return;
        }

        view('relatorios/resultado', compact('titulo', 'dados', 'tipo', 'inicio', 'fim', 'formato'));
    }

    private function exportCsv(string $titulo, array $dados): void
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . Security_slug($titulo) . '.csv"');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
        if ($dados) {
            fputcsv($out, array_keys($dados[0]), ';');
            foreach ($dados as $row) {
                fputcsv($out, $row, ';');
            }
        }
        fclose($out);
        exit;
    }
}

function Security_slug(string $t): string
{
    return preg_replace('/[^a-z0-9]+/', '-', strtolower(iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $t))) ?: 'relatorio';
}
