<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Security;

class SuperAdminController
{
    public function loginForm(): void
    {
        view('admin/login', ['title' => 'Super Admin']);
    }

    public function login(): void
    {
        verify_csrf();
        if (Auth::attemptSuperAdmin(request('email'), request('senha'))) {
            redirect('superadmin');
        }
        redirect('superadmin/login');
    }

    public function logout(): void
    {
        Auth::logoutSuper();
        redirect('superadmin/login');
    }

    public function index(): void
    {
        $stats = [
            'empresas' => Database::fetch("SELECT COUNT(*) t FROM empresas")['t'],
            'ativas' => Database::fetch("SELECT COUNT(*) t FROM empresas WHERE status IN ('ativa','trial')")['t'],
            'bloqueadas' => Database::fetch("SELECT COUNT(*) t FROM empresas WHERE status='bloqueada'")['t'],
            'usuarios' => Database::fetch("SELECT COUNT(*) t FROM usuarios")['t'],
            'tickets' => Database::fetch("SELECT COUNT(*) t FROM suporte_tickets WHERE status IN ('aberto','em_andamento')")['t'],
        ];

        $faturamentoMes = Database::fetch(
            "SELECT COALESCE(SUM(p.preco),0) t FROM empresas e
             INNER JOIN planos p ON p.id=e.plano_id
             WHERE e.status IN ('ativa','trial')"
        );
        $stats['mrr'] = (float)$faturamentoMes['t'];
        $stats['arr'] = $stats['mrr'] * 12;

        $empresas = Database::fetchAll(
            "SELECT e.*, p.nome as plano_nome FROM empresas e
             LEFT JOIN planos p ON p.id=e.plano_id
             ORDER BY e.created_at DESC LIMIT 20"
        );
        $planos = Database::fetchAll('SELECT * FROM planos ORDER BY ordem');

        view('admin/dashboard', compact('stats', 'empresas', 'planos'));
    }

    public function empresas(): void
    {
        $q = trim(request('q', ''));
        if ($q) {
            $empresas = Database::fetchAll(
                "SELECT e.*, p.nome as plano_nome FROM empresas e LEFT JOIN planos p ON p.id=e.plano_id
                 WHERE e.nome_salao LIKE ? OR e.email LIKE ? OR e.slug LIKE ? ORDER BY e.id DESC",
                ["%$q%", "%$q%", "%$q%"]
            );
        } else {
            $empresas = Database::fetchAll(
                "SELECT e.*, p.nome as plano_nome FROM empresas e LEFT JOIN planos p ON p.id=e.plano_id ORDER BY e.id DESC"
            );
        }
        view('admin/empresas', compact('empresas', 'q'));
    }

    public function statusEmpresa(): void
    {
        verify_csrf();
        $id = (int) request('id');
        $status = request('status');
        if (in_array($status, ['ativa','trial','bloqueada','cancelada'], true)) {
            Database::update('empresas', ['status' => $status], 'id=?', [$id]);
            flash('success', 'Status atualizado.');
        }
        redirect('superadmin/empresas');
    }

    public function planos(): void
    {
        $planos = Database::fetchAll('SELECT * FROM planos ORDER BY ordem');
        view('admin/planos', compact('planos'));
    }

    public function salvarPlano(): void
    {
        verify_csrf();
        $id = (int) request('id', 0);
        $data = [
            'nome' => request('nome'),
            'descricao' => request('descricao'),
            'preco' => (float) request('preco'),
            'limite_clientes' => (int) request('limite_clientes'),
            'limite_funcionarios' => (int) request('limite_funcionarios'),
            'limite_agendamentos' => (int) request('limite_agendamentos'),
            'limite_armazenamento_mb' => (int) request('limite_armazenamento_mb'),
            'destaque' => request('destaque') ? 1 : 0,
            'ativo' => request('ativo') ? 1 : 0,
        ];
        if ($id) {
            Database::update('planos', $data, 'id=?', [$id]);
        }
        flash('success', 'Plano atualizado.');
        redirect('superadmin/planos');
    }

    public function cupons(): void
    {
        $cupons = Database::fetchAll('SELECT * FROM cupons ORDER BY id DESC');
        view('admin/cupons', compact('cupons'));
    }

    public function salvarCupom(): void
    {
        verify_csrf();
        Database::insert('cupons', [
            'codigo' => strtoupper(request('codigo')),
            'descricao' => request('descricao'),
            'tipo' => request('tipo', 'percentual'),
            'valor' => (float) request('valor'),
            'usos_maximos' => request('usos_maximos') ?: null,
            'valido_ate' => request('valido_ate') ?: null,
            'ativo' => 1
        ]);
        flash('success', 'Cupom criado.');
        redirect('superadmin/cupons');
    }

    public function notificar(): void
    {
        verify_csrf();
        $empresas = Database::fetchAll("SELECT id FROM empresas WHERE status IN ('ativa','trial')");
        foreach ($empresas as $e) {
            Database::insert('notificacoes', [
                'empresa_id' => $e['id'],
                'titulo' => request('titulo'),
                'mensagem' => request('mensagem'),
                'tipo' => 'sistema'
            ]);
        }
        flash('success', 'Notificação enviada para todas as empresas.');
        redirect('superadmin');
    }
}
