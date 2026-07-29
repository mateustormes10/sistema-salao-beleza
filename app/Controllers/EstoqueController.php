<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Tenant;
use App\Models\Produto;

class EstoqueController
{
    public function index(string $slug): void
    {
        Tenant::requireTenant($slug);
        $produtos = Produto::all('nome ASC');
        $movimentos = Database::fetchAll(
            "SELECT m.*, p.nome as produto_nome, u.nome as usuario_nome
             FROM estoque_movimentos m
             LEFT JOIN produtos p ON p.id = m.produto_id
             LEFT JOIN usuarios u ON u.id = m.usuario_id
             WHERE m.empresa_id = ? ORDER BY m.id DESC LIMIT 50",
            [Tenant::id()]
        );
        view('estoque/index', compact('produtos', 'movimentos'));
    }

    public function movimentar(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $produtoId = (int) request('produto_id');
        $tipo = request('tipo', 'entrada');
        $qtd = (int) request('quantidade');
        $produto = Produto::find($produtoId);
        if (!$produto || $qtd <= 0) {
            flash('error', 'Dados inválidos.');
            redirect($slug . '/estoque');
        }
        $anterior = (int)$produto['quantidade'];
        $nova = match ($tipo) {
            'entrada' => $anterior + $qtd,
            'saida', 'baixa' => max(0, $anterior - $qtd),
            'inventario' => $qtd,
            'transferencia' => max(0, $anterior - $qtd),
            default => $anterior
        };
        Produto::update($produtoId, ['quantidade' => $nova]);
        Database::insert('estoque_movimentos', [
            'empresa_id' => Tenant::id(),
            'produto_id' => $produtoId,
            'tipo' => $tipo,
            'quantidade' => $qtd,
            'quantidade_anterior' => $anterior,
            'quantidade_nova' => $nova,
            'lote' => request('lote'),
            'validade' => request('validade') ?: null,
            'motivo' => request('motivo'),
            'usuario_id' => Auth::id()
        ]);
        flash('success', 'Movimentação registrada.');
        redirect($slug . '/estoque');
    }
}
