<?php
namespace App\Models;

class Cliente extends Model
{
    protected static string $table = 'clientes';
}

class Servico extends Model
{
    protected static string $table = 'servicos';
}

class Funcionario extends Model
{
    protected static string $table = 'usuarios';

    public static function profissionais(): array
    {
        return \App\Core\Database::fetchAll(
            "SELECT * FROM usuarios WHERE empresa_id = ? AND tipo != 'cliente' AND ativo = 1 ORDER BY nome",
            [self::empresaId()]
        );
    }
}

class Produto extends Model
{
    protected static string $table = 'produtos';

    public static function emFalta(): array
    {
        return \App\Core\Database::fetchAll(
            "SELECT * FROM produtos WHERE empresa_id = ? AND quantidade <= estoque_minimo AND ativo = 1 ORDER BY quantidade ASC LIMIT 10",
            [self::empresaId()]
        );
    }
}

class Fornecedor extends Model
{
    protected static string $table = 'fornecedores';
}

class Agendamento extends Model
{
    protected static string $table = 'agendamentos';

    public static function doDia(?string $data = null): array
    {
        $data = $data ?: date('Y-m-d');
        return \App\Core\Database::fetchAll(
            "SELECT a.*, c.nome as cliente_nome, c.foto as cliente_foto, c.telefone as cliente_telefone,
                    u.nome as funcionario_nome, s.nome as servico_nome, s.cor as servico_cor
             FROM agendamentos a
             LEFT JOIN clientes c ON c.id = a.cliente_id AND c.empresa_id = a.empresa_id
             LEFT JOIN usuarios u ON u.id = a.funcionario_id AND u.empresa_id = a.empresa_id
             LEFT JOIN servicos s ON s.id = a.servico_id AND s.empresa_id = a.empresa_id
             WHERE a.empresa_id = ? AND DATE(a.data_hora) = ?
             ORDER BY a.data_hora ASC",
            [self::empresaId(), $data]
        );
    }

    public static function periodo(string $inicio, string $fim): array
    {
        return \App\Core\Database::fetchAll(
            "SELECT a.*, c.nome as cliente_nome, u.nome as funcionario_nome, s.nome as servico_nome
             FROM agendamentos a
             LEFT JOIN clientes c ON c.id = a.cliente_id
             LEFT JOIN usuarios u ON u.id = a.funcionario_id
             LEFT JOIN servicos s ON s.id = a.servico_id
             WHERE a.empresa_id = ? AND a.data_hora BETWEEN ? AND ?
             ORDER BY a.data_hora ASC",
            [self::empresaId(), $inicio, $fim]
        );
    }
}

class Lancamento extends Model
{
    protected static string $table = 'lancamentos';
}

class Caixa extends Model
{
    protected static string $table = 'caixas';

    public static function aberto(): ?array
    {
        return \App\Core\Database::fetch(
            "SELECT * FROM caixas WHERE empresa_id = ? AND status = 'aberto' ORDER BY id DESC LIMIT 1",
            [self::empresaId()]
        );
    }
}

class Comissao extends Model
{
    protected static string $table = 'comissoes';
}

class Notificacao extends Model
{
    protected static string $table = 'notificacoes';
}
