<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Tenant;
use App\Models\Agendamento;
use App\Models\Cliente;
use App\Models\Funcionario;
use App\Models\Servico;

class AgendaController
{
    public function index(string $slug): void
    {
        Tenant::requireTenant($slug);
        $view = request('view', 'diario');
        $data = request('data', date('Y-m-d'));

        $inicio = $data . ' 00:00:00';
        $fim = $data . ' 23:59:59';

        if ($view === 'semanal') {
            $ts = strtotime($data);
            $inicio = date('Y-m-d', strtotime('monday this week', $ts)) . ' 00:00:00';
            $fim = date('Y-m-d', strtotime('sunday this week', $ts)) . ' 23:59:59';
        } elseif ($view === 'mensal') {
            $inicio = date('Y-m-01', strtotime($data)) . ' 00:00:00';
            $fim = date('Y-m-t', strtotime($data)) . ' 23:59:59';
        }

        $agendamentos = Agendamento::periodo($inicio, $fim);
        $clientes = Cliente::all('nome ASC', 500);
        $servicos = Servico::all('nome ASC', 200);
        $funcionarios = Funcionario::profissionais();
        $empresa = Tenant::get();

        view('agenda/index', compact('agendamentos', 'clientes', 'servicos', 'funcionarios', 'view', 'data', 'empresa'));
    }

    public function salvar(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);

        $id = (int) request('id', 0);
        $dataHora = request('data') . ' ' . request('hora') . ':00';
        $tempo = (int) request('tempo_estimado', 60);

        $payload = [
            'cliente_id' => request('cliente_id') ?: null,
            'funcionario_id' => request('funcionario_id') ?: null,
            'servico_id' => request('servico_id') ?: null,
            'data_hora' => $dataHora,
            'data_fim' => date('Y-m-d H:i:s', strtotime($dataHora) + ($tempo * 60)),
            'tempo_estimado' => $tempo,
            'valor' => (float) str_replace(['.', ','], ['', '.'], request('valor', '0')),
            'status' => request('status', 'agendado'),
            'observacoes' => request('observacoes'),
            'cor' => request('cor'),
            'forma_pagamento' => request('forma_pagamento'),
            'pagamento_status' => request('pagamento_status', 'pendente'),
            'lembrete_whatsapp' => request('lembrete_whatsapp') ? 1 : 0,
            'lembrete_email' => request('lembrete_email') ? 1 : 0,
        ];

        if ($id) {
            Agendamento::update($id, $payload);
            audit('atualizar', 'agendamentos', $id, null, $payload);
            flash('success', 'Agendamento atualizado.');
        } else {
            $payload['created_by'] = Auth::id();
            $newId = Agendamento::create($payload);
            audit('criar', 'agendamentos', $newId, null, $payload);

            // Repetição
            $repetir = request('repetir');
            if ($repetir && $repetir !== 'nao') {
                $vezes = min(12, (int) request('repetir_vezes', 4));
                for ($i = 1; $i <= $vezes; $i++) {
                    $interval = match ($repetir) {
                        'semanal' => "+{$i} week",
                        'quinzenal' => '+' . ($i * 2) . ' week',
                        'mensal' => "+{$i} month",
                        default => "+{$i} day"
                    };
                    $copia = $payload;
                    $copia['data_hora'] = date('Y-m-d H:i:s', strtotime($dataHora . ' ' . $interval));
                    $copia['data_fim'] = date('Y-m-d H:i:s', strtotime($copia['data_hora']) + ($tempo * 60));
                    $copia['recorrencia'] = $repetir;
                    $copia['recorrencia_pai_id'] = $newId;
                    Agendamento::create($copia);
                }
            }
            flash('success', 'Agendamento criado.');
        }

        redirect($slug . '/agenda?data=' . request('data'));
    }

    public function status(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $id = (int) request('id');
        $status = request('status');
        $allowed = ['agendado','confirmado','em_atendimento','finalizado','cancelado','faltou','remarcado'];
        if ($id && in_array($status, $allowed, true)) {
            Agendamento::update($id, ['status' => $status]);
            audit('status', 'agendamentos', $id, null, ['status' => $status]);

            if ($status === 'finalizado') {
                $ag = Agendamento::find($id);
                if ($ag && $ag['valor'] > 0) {
                    Database::insert('lancamentos', [
                        'empresa_id' => Tenant::id(),
                        'tipo' => 'receita',
                        'descricao' => 'Serviço #' . $id,
                        'valor' => $ag['valor'],
                        'data_vencimento' => date('Y-m-d'),
                        'data_pagamento' => date('Y-m-d'),
                        'status' => 'pago',
                        'forma_pagamento' => $ag['forma_pagamento'] ?: 'dinheiro',
                        'agendamento_id' => $id,
                        'cliente_id' => $ag['cliente_id'],
                        'created_by' => Auth::id()
                    ]);
                    if ($ag['cliente_id']) {
                        Database::query(
                            "UPDATE clientes SET total_gasto = total_gasto + ?, ultima_visita = CURDATE(), pontos_fidelidade = pontos_fidelidade + FLOOR(?) 
                             WHERE id = ? AND empresa_id = ?",
                            [$ag['valor'], $ag['valor'], $ag['cliente_id'], Tenant::id()]
                        );
                    }
                    if ($ag['funcionario_id']) {
                        $func = Database::fetch('SELECT comissao_percentual FROM usuarios WHERE id = ? AND empresa_id = ?', [$ag['funcionario_id'], Tenant::id()]);
                        $perc = (float)($func['comissao_percentual'] ?? 0);
                        if ($perc > 0) {
                            Database::insert('comissoes', [
                                'empresa_id' => Tenant::id(),
                                'funcionario_id' => $ag['funcionario_id'],
                                'agendamento_id' => $id,
                                'servico_id' => $ag['servico_id'],
                                'valor_servico' => $ag['valor'],
                                'percentual' => $perc,
                                'valor_comissao' => round($ag['valor'] * $perc / 100, 2),
                                'data_referencia' => date('Y-m-d'),
                                'status' => 'pendente'
                            ]);
                        }
                    }
                }
            }
        }
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            json_response(['ok' => true]);
        }
        redirect($slug . '/agenda');
    }

    public function excluir(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $id = (int) request('id');
        if ($id) {
            Agendamento::delete($id);
            audit('excluir', 'agendamentos', $id);
            flash('success', 'Agendamento excluído.');
        }
        redirect($slug . '/agenda');
    }

    public function mover(string $slug): void
    {
        verify_csrf();
        Tenant::requireTenant($slug);
        $id = (int) request('id');
        $novaData = request('data_hora');
        if ($id && $novaData) {
            $ag = Agendamento::find($id);
            if ($ag) {
                $tempo = (int)$ag['tempo_estimado'];
                Agendamento::update($id, [
                    'data_hora' => $novaData,
                    'data_fim' => date('Y-m-d H:i:s', strtotime($novaData) + ($tempo * 60))
                ]);
                json_response(['ok' => true]);
            }
        }
        json_response(['ok' => false], 400);
    }
}
