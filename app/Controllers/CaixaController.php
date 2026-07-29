<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Tenant;
use App\Models\Caixa;

class CaixaController
{
    public function index(string $slug): void
    {
        Tenant::requireTenant($slug);
        $caixa = Caixa::aberto();
        $movimentos = [];
        if ($caixa) {
            $movimentos = Database::fetchAll(
                "SELECT * FROM caixa_movimentos WHERE empresa_id = ? AND caixa_id = ? ORDER BY id DESC",
                [Tenant::id(), $caixa['id']]
            );
        }
        $historico = Database::fetchAll(
            "SELECT c.*, u.nome as usuario_nome FROM caixas c
             LEFT JOIN usuarios u ON u.id = c.usuario_id
             WHERE c.empresa_id = ? ORDER BY c.id DESC LIMIT 20",
            [Tenant::id()]
        );
        view('caixa/index', compact('caixa', 'movimentos', 'historico'));
    }

    public function abrir(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        if (Caixa::aberto()) {
            flash('error', 'Já existe um caixa aberto.');
            redirect($slug . '/caixa');
        }
        Caixa::create([
            'usuario_id' => Auth::id(),
            'valor_abertura' => (float) str_replace(['.', ','], ['', '.'], request('valor_abertura', '0')),
            'status' => 'aberto'
        ]);
        flash('success', 'Caixa aberto.');
        redirect($slug . '/caixa');
    }

    public function movimentar(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $caixa = Caixa::aberto();
        if (!$caixa) {
            flash('error', 'Abra o caixa primeiro.');
            redirect($slug . '/caixa');
        }
        Database::insert('caixa_movimentos', [
            'empresa_id' => Tenant::id(),
            'caixa_id' => $caixa['id'],
            'tipo' => request('tipo', 'entrada'),
            'valor' => (float) str_replace(['.', ','], ['', '.'], request('valor', '0')),
            'forma_pagamento' => request('forma_pagamento', 'dinheiro'),
            'descricao' => request('descricao'),
            'usuario_id' => Auth::id()
        ]);
        flash('success', 'Movimentação registrada.');
        redirect($slug . '/caixa');
    }

    public function fechar(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $caixa = Caixa::aberto();
        if (!$caixa) {
            flash('error', 'Nenhum caixa aberto.');
            redirect($slug . '/caixa');
        }
        $movs = Database::fetchAll('SELECT tipo, valor FROM caixa_movimentos WHERE caixa_id = ? AND empresa_id = ?', [$caixa['id'], Tenant::id()]);
        $esperado = (float)$caixa['valor_abertura'];
        foreach ($movs as $m) {
            if (in_array($m['tipo'], ['entrada', 'suprimento'], true)) $esperado += (float)$m['valor'];
            else $esperado -= (float)$m['valor'];
        }
        $fechamento = (float) str_replace(['.', ','], ['', '.'], request('valor_fechamento', '0'));
        Caixa::update($caixa['id'], [
            'valor_fechamento' => $fechamento,
            'valor_esperado' => $esperado,
            'diferenca' => $fechamento - $esperado,
            'status' => 'fechado',
            'fechado_em' => date('Y-m-d H:i:s'),
            'observacoes' => request('observacoes')
        ]);
        flash('success', 'Caixa fechado.');
        redirect($slug . '/caixa');
    }
}
