<?php
namespace App\Models;

use App\Core\Database;

class Empresa extends Model
{
    protected static string $table = 'empresas';
    protected static bool $tenantScoped = false;

    public static function createWithAdmin(array $empresaData, array $adminData): array
    {
        Database::beginTransaction();
        try {
            if (empty($empresaData['codigo_agendamento'])) {
                $empresaData['codigo_agendamento'] = substr(bin2hex(random_bytes(8)), 0, 14);
            }
            $empresaId = Database::insert('empresas', $empresaData);

            $adminData['empresa_id'] = $empresaId;
            $adminData['tipo'] = 'admin';
            $adminId = Database::insert('usuarios', $adminData);

            // Categorias financeiras padrão
            $cats = [
                ['empresa_id' => $empresaId, 'nome' => 'Serviços', 'tipo' => 'receita', 'cor' => '#10B981'],
                ['empresa_id' => $empresaId, 'nome' => 'Produtos', 'tipo' => 'receita', 'cor' => '#3B82F6'],
                ['empresa_id' => $empresaId, 'nome' => 'Aluguel', 'tipo' => 'despesa', 'cor' => '#EF4444'],
                ['empresa_id' => $empresaId, 'nome' => 'Salários', 'tipo' => 'despesa', 'cor' => '#F59E0B'],
                ['empresa_id' => $empresaId, 'nome' => 'Fornecedores', 'tipo' => 'despesa', 'cor' => '#8B5CF6'],
            ];
            foreach ($cats as $c) {
                Database::insert('categorias_financeiras', $c);
            }

            Database::insert('fidelidade_regras', [
                'empresa_id' => $empresaId,
                'pontos_por_real' => 1,
                'cashback_percentual' => 0,
                'ativo' => 1
            ]);

            // Serviços exemplo
            $servicos = [
                ['empresa_id' => $empresaId, 'nome' => 'Corte Feminino', 'tempo_minutos' => 45, 'preco' => 80, 'cor' => '#6B46C1'],
                ['empresa_id' => $empresaId, 'nome' => 'Coloração', 'tempo_minutos' => 120, 'preco' => 250, 'cor' => '#EC4899'],
                ['empresa_id' => $empresaId, 'nome' => 'Manicure', 'tempo_minutos' => 40, 'preco' => 45, 'cor' => '#10B981'],
                ['empresa_id' => $empresaId, 'nome' => 'Escova', 'tempo_minutos' => 60, 'preco' => 70, 'cor' => '#3B82F6'],
            ];
            foreach ($servicos as $s) {
                Database::insert('servicos', $s);
            }

            Database::commit();
            return ['empresa_id' => $empresaId, 'admin_id' => $adminId];
        } catch (\Throwable $e) {
            Database::rollBack();
            throw $e;
        }
    }
}
