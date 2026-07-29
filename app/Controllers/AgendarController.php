<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Tenant;

/**
 * Chat de agendamento estilo Markey — público, com ou sem login
 */
class AgendarController
{
    public function index(string $slug): void
    {
        $empresa = Tenant::requireTenant($slug);
        Auth::startSession();

        $servicos = Database::fetchAll(
            "SELECT id, nome, tempo_minutos, preco, cor, descricao FROM servicos WHERE empresa_id = ? AND ativo = 1 ORDER BY nome",
            [$empresa['id']]
        );
        $profissionais = Database::fetchAll(
            "SELECT id, nome, foto, cargo FROM usuarios WHERE empresa_id = ? AND ativo = 1 AND tipo NOT IN ('cliente') ORDER BY nome",
            [$empresa['id']]
        );

        $cliente = $_SESSION['cliente_portal'] ?? null;
        // Isolamento: cliente só desta empresa
        if ($cliente && (int)($cliente['empresa_id'] ?? 0) !== (int)$empresa['id']) {
            unset($_SESSION['cliente_portal']);
            $cliente = null;
        }

        view('cliente/agendar-chat', [
            'title' => 'Agendar — ' . $empresa['nome_fantasia'],
            'empresa' => $empresa,
            'servicos' => $servicos,
            'profissionais' => $profissionais,
            'cliente' => $cliente,
            'linkPublico' => url($slug . '/agendar')
        ]);
    }

    /** Link curto tipo Markey: /b/{codigo} */
    public function porCodigo(string $codigo): void
    {
        $empresa = Database::fetch('SELECT slug FROM empresas WHERE codigo_agendamento = ?', [$codigo]);
        if (!$empresa) {
            view('errors/empresa-nao-encontrada', ['title' => 'Link inválido', 'slug' => $codigo]);
            return;
        }
        redirect($empresa['slug'] . '/agendar');
    }

    public function enviar(string $slug): void
    {
        verify_csrf();
        $empresa = Tenant::requireTenant($slug);
        Auth::startSession();

        $step = request('step');
        $payload = [
            'servico_id' => (int) request('servico_id', 0),
            'funcionario_id' => request('funcionario_id') ? (int) request('funcionario_id') : null,
            'data' => request('data'),
            'hora' => request('hora'),
            'nome' => trim(request('nome', '')),
            'telefone' => trim(request('telefone', '')),
            'observacoes' => trim(request('observacoes', '')),
        ];

        if ($step === 'horarios') {
            $horarios = $this->horariosDisponiveis($empresa, $payload['data'], $payload['servico_id'], $payload['funcionario_id']);
            json_response(['ok' => true, 'horarios' => $horarios]);
        }

        if ($step === 'confirmar') {
            $servico = Database::fetch(
                'SELECT * FROM servicos WHERE id = ? AND empresa_id = ? AND ativo = 1',
                [$payload['servico_id'], $empresa['id']]
            );
            if (!$servico || !$payload['data'] || !$payload['hora']) {
                json_response(['ok' => false, 'error' => 'Dados incompletos.'], 422);
            }

            $portal = $_SESSION['cliente_portal'] ?? null;
            $clienteId = $portal['id'] ?? null;

            $telLimpo = preg_replace('/\D/', '', $payload['telefone'] ?? '');
            // Remove 55 do país se vier junto
            if (strlen($telLimpo) >= 12 && str_starts_with($telLimpo, '55')) {
                $telLimpo = substr($telLimpo, 2);
            }
            $telefoneValido = (bool) preg_match('/^\d{10,11}$/', $telLimpo)
                && preg_match('/^[1-9][1-9]\d{8,9}$/', $telLimpo);

            $precisaTelefone = !$clienteId;
            if ($clienteId) {
                $cliCheck = Database::fetch(
                    'SELECT id, nome, whatsapp, telefone FROM clientes WHERE id = ? AND empresa_id = ?',
                    [$clienteId, $empresa['id']]
                );
                if (!$cliCheck) {
                    $clienteId = null;
                    $precisaTelefone = true;
                } else {
                    $precisaTelefone = empty($cliCheck['whatsapp']) && empty($cliCheck['telefone']);
                }
            }

            if ($precisaTelefone || $payload['telefone'] !== '') {
                if (!$telefoneValido) {
                    json_response([
                        'ok' => false,
                        'error' => 'WhatsApp inválido. Use DDD + número, ex: (11) 99999-9999 — só números.',
                        'field' => 'telefone'
                    ], 422);
                }
            }

            // Guest: cria/atualiza cliente rápido com nome + telefone
            if (!$clienteId) {
                if (strlen($payload['nome']) < 2) {
                    json_response(['ok' => false, 'error' => 'Informe seu nome.', 'field' => 'nome'], 422);
                }
                $telFormatado = $this->formatarTelefoneBr($telLimpo);
                $existente = Database::fetch(
                    "SELECT id FROM clientes WHERE empresa_id = ? AND (
                        REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(telefone,'(',''),')',''),'-',''),' ',''),'+','') LIKE ?
                        OR REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(whatsapp,'(',''),')',''),'-',''),' ',''),'+','') LIKE ?
                     ) LIMIT 1",
                    [$empresa['id'], '%' . substr($telLimpo, -9) . '%', '%' . substr($telLimpo, -9) . '%']
                );
                if ($existente) {
                    $clienteId = (int)$existente['id'];
                    Database::update('clientes', [
                        'nome' => $payload['nome'],
                        'whatsapp' => $telFormatado,
                        'telefone' => $telFormatado
                    ], 'id = ? AND empresa_id = ?', [$clienteId, $empresa['id']]);
                } else {
                    $clienteId = Database::insert('clientes', [
                        'empresa_id' => $empresa['id'],
                        'nome' => $payload['nome'],
                        'telefone' => $telFormatado,
                        'whatsapp' => $telFormatado,
                        'is_guest' => 1,
                        'ativo' => 1
                    ]);
                }
                $_SESSION['cliente_portal'] = [
                    'id' => $clienteId,
                    'empresa_id' => (int)$empresa['id'],
                    'nome' => $payload['nome'],
                    'email' => null,
                    'foto' => null,
                    'provider' => null,
                    'guest' => true
                ];
            } else {
                $cli = Database::fetch('SELECT * FROM clientes WHERE id = ? AND empresa_id = ?', [$clienteId, $empresa['id']]);
                $payload['nome'] = $cli['nome'] ?? $payload['nome'];
                if ($telefoneValido && (empty($cli['whatsapp']) || empty($cli['telefone']))) {
                    $telFormatado = $this->formatarTelefoneBr($telLimpo);
                    Database::update('clientes', [
                        'whatsapp' => $telFormatado,
                        'telefone' => $telFormatado
                    ], 'id = ? AND empresa_id = ?', [$clienteId, $empresa['id']]);
                }
            }

            $dataHora = $payload['data'] . ' ' . $payload['hora'] . ':00';
            $tempo = (int)$servico['tempo_minutos'];

            // Conflito simples
            $conflito = Database::fetch(
                "SELECT id FROM agendamentos WHERE empresa_id = ? AND status NOT IN ('cancelado','faltou')
                 AND data_hora = ?" . ($payload['funcionario_id'] ? ' AND funcionario_id = ?' : ''),
                $payload['funcionario_id']
                    ? [$empresa['id'], $dataHora, $payload['funcionario_id']]
                    : [$empresa['id'], $dataHora]
            );
            if ($conflito) {
                json_response(['ok' => false, 'error' => 'Horário indisponível. Escolha outro.'], 409);
            }

            $id = Database::insert('agendamentos', [
                'empresa_id' => $empresa['id'],
                'cliente_id' => $clienteId,
                'funcionario_id' => $payload['funcionario_id'],
                'servico_id' => $servico['id'],
                'data_hora' => $dataHora,
                'data_fim' => date('Y-m-d H:i:s', strtotime($dataHora) + $tempo * 60),
                'tempo_estimado' => $tempo,
                'valor' => $servico['preco'],
                'status' => 'agendado',
                'observacoes' => $payload['observacoes'] ?: null,
                'cor' => $servico['cor'],
                'pagamento_status' => 'pendente'
            ]);

            json_response([
                'ok' => true,
                'agendamento_id' => $id,
                'resumo' => [
                    'servico' => $servico['nome'],
                    'data' => date('d/m/Y', strtotime($payload['data'])),
                    'hora' => $payload['hora'],
                    'valor' => money($servico['preco']),
                    'nome' => $payload['nome']
                ]
            ]);
        }

        json_response(['ok' => false, 'error' => 'Ação inválida.'], 400);
    }

    private function horariosDisponiveis(array $empresa, ?string $data, int $servicoId, ?int $funcionarioId): array
    {
        if (!$data || strtotime($data) < strtotime(date('Y-m-d'))) {
            return [];
        }

        $abertura = substr($empresa['horario_abertura'] ?? '08:00:00', 0, 5);
        $fechamento = substr($empresa['horario_fechamento'] ?? '20:00:00', 0, 5);
        $servico = Database::fetch('SELECT tempo_minutos FROM servicos WHERE id = ? AND empresa_id = ?', [$servicoId, $empresa['id']]);
        $tempo = (int)($servico['tempo_minutos'] ?? 60);

        $ocupados = Database::fetchAll(
            "SELECT DATE_FORMAT(data_hora, '%H:%i') as hora FROM agendamentos
             WHERE empresa_id = ? AND DATE(data_hora) = ? AND status NOT IN ('cancelado','faltou')"
            . ($funcionarioId ? ' AND funcionario_id = ?' : ''),
            $funcionarioId ? [$empresa['id'], $data, $funcionarioId] : [$empresa['id'], $data]
        );
        $ocupadosMap = array_column($ocupados, 'hora');

        $slots = [];
        $start = strtotime($data . ' ' . $abertura);
        $end = strtotime($data . ' ' . $fechamento);
        $now = time();

        for ($t = $start; $t + ($tempo * 60) <= $end; $t += 30 * 60) {
            if ($data === date('Y-m-d') && $t <= $now + 1800) continue;
            $hora = date('H:i', $t);
            if (!in_array($hora, $ocupadosMap, true)) {
                $slots[] = $hora;
            }
        }
        return $slots;
    }

    private function formatarTelefoneBr(string $digitos): string
    {
        $d = preg_replace('/\D/', '', $digitos);
        if (strlen($d) === 11) {
            return sprintf('(%s) %s-%s', substr($d, 0, 2), substr($d, 2, 5), substr($d, 7));
        }
        if (strlen($d) === 10) {
            return sprintf('(%s) %s-%s', substr($d, 0, 2), substr($d, 2, 4), substr($d, 6));
        }
        return $d;
    }
}
