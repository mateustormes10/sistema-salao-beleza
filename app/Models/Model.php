<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Tenant;

/**
 * Model base com isolamento multi-tenant obrigatório
 */
abstract class Model
{
    protected static string $table;
    protected static bool $tenantScoped = true;

    protected static function empresaId(): int
    {
        $id = Tenant::id();
        if (!$id && static::$tenantScoped) {
            throw new \RuntimeException('Tenant não definido. Isolamento de dados bloqueado.');
        }
        return (int)$id;
    }

    public static function all(string $orderBy = 'id DESC', int $limit = 100): array
    {
        if (static::$tenantScoped) {
            return Database::fetchAll(
                "SELECT * FROM " . static::$table . " WHERE empresa_id = ? ORDER BY {$orderBy} LIMIT {$limit}",
                [self::empresaId()]
            );
        }
        return Database::fetchAll("SELECT * FROM " . static::$table . " ORDER BY {$orderBy} LIMIT {$limit}");
    }

    public static function find(int $id): ?array
    {
        if (static::$tenantScoped) {
            return Database::fetch(
                "SELECT * FROM " . static::$table . " WHERE id = ? AND empresa_id = ?",
                [$id, self::empresaId()]
            );
        }
        return Database::fetch("SELECT * FROM " . static::$table . " WHERE id = ?", [$id]);
    }

    public static function create(array $data): int
    {
        if (static::$tenantScoped) {
            $data['empresa_id'] = self::empresaId();
        }
        return Database::insert(static::$table, $data);
    }

    public static function update(int $id, array $data): int
    {
        if (static::$tenantScoped) {
            return Database::update(static::$table, $data, 'id = ? AND empresa_id = ?', [$id, self::empresaId()]);
        }
        return Database::update(static::$table, $data, 'id = ?', [$id]);
    }

    public static function delete(int $id): int
    {
        if (static::$tenantScoped) {
            return Database::delete(static::$table, 'id = ? AND empresa_id = ?', [$id, self::empresaId()]);
        }
        return Database::delete(static::$table, 'id = ?', [$id]);
    }

    public static function count(string $where = '1=1', array $params = []): int
    {
        if (static::$tenantScoped) {
            $where = "empresa_id = ? AND ({$where})";
            array_unshift($params, self::empresaId());
        }
        $row = Database::fetch("SELECT COUNT(*) as total FROM " . static::$table . " WHERE {$where}", $params);
        return (int)($row['total'] ?? 0);
    }

    public static function search(string $term, array $fields, int $limit = 50): array
    {
        $likes = implode(' OR ', array_map(fn($f) => "{$f} LIKE ?", $fields));
        $params = array_fill(0, count($fields), '%' . $term . '%');

        if (static::$tenantScoped) {
            array_unshift($params, self::empresaId());
            return Database::fetchAll(
                "SELECT * FROM " . static::$table . " WHERE empresa_id = ? AND ({$likes}) ORDER BY id DESC LIMIT {$limit}",
                $params
            );
        }
        return Database::fetchAll(
            "SELECT * FROM " . static::$table . " WHERE ({$likes}) ORDER BY id DESC LIMIT {$limit}",
            $params
        );
    }
}
