<?php
namespace App\Core;

class Tenant
{
    private static ?array $empresa = null;

    public static function set(?array $empresa): void
    {
        self::$empresa = $empresa;
        if ($empresa && !empty($empresa['fuso_horario'])) {
            date_default_timezone_set($empresa['fuso_horario']);
        }
    }

    public static function get(): ?array
    {
        return self::$empresa;
    }

    public static function id(): ?int
    {
        return self::$empresa['id'] ?? null;
    }

    public static function slug(): ?string
    {
        return self::$empresa['slug'] ?? null;
    }

    public static function cor(): string
    {
        return self::$empresa['cor_principal'] ?? '#6B46C1';
    }

    public static function findBySlug(string $slug): ?array
    {
        return Database::fetch(
            "SELECT e.*, p.nome as plano_nome, p.codigo as plano_codigo,
                    p.limite_clientes, p.limite_funcionarios, p.limite_agendamentos, p.limite_armazenamento_mb
             FROM empresas e
             LEFT JOIN planos p ON p.id = e.plano_id
             WHERE e.slug = ?",
            [$slug]
        );
    }

    public static function requireTenant(string $slug): array
    {
        $empresa = self::findBySlug($slug);
        if (!$empresa) {
            view('errors/empresa-nao-encontrada', [
                'title' => 'Empresa não encontrada',
                'slug' => $slug
            ]);
            exit;
        }

        if (in_array($empresa['status'], ['bloqueada', 'cancelada'], true)) {
            view('errors/empresa-bloqueada', [
                'title' => 'Empresa indisponível',
                'empresa' => $empresa
            ]);
            exit;
        }

        self::set($empresa);
        return $empresa;
    }

    /** Garante que queries sempre filtrem pela empresa atual */
    public static function scope(string $sql): string
    {
        // Helper documentacional — isolation é feita nos Models
        return $sql;
    }
}
