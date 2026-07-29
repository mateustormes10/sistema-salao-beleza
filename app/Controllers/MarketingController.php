<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Tenant;

class MarketingController
{
    public function index(string $slug): void
    {
        Tenant::requireTenant($slug);
        $campanhas = Database::fetchAll('SELECT * FROM campanhas WHERE empresa_id=? ORDER BY id DESC', [Tenant::id()]);
        $aniversariantes = Database::fetchAll(
            "SELECT id, nome, telefone, whatsapp, email, data_nascimento FROM clientes
             WHERE empresa_id=? AND MONTH(data_nascimento)=MONTH(CURDATE()) AND ativo=1",
            [Tenant::id()]
        );
        view('marketing/index', compact('campanhas', 'aniversariantes'));
    }

    public function salvar(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        Database::insert('campanhas', [
            'empresa_id' => Tenant::id(),
            'titulo' => request('titulo'),
            'mensagem' => request('mensagem'),
            'canal' => request('canal', 'whatsapp'),
            'status' => 'rascunho',
            'created_by' => Auth::id()
        ]);
        flash('success', 'Campanha criada.');
        redirect($slug . '/marketing');
    }
}
