<?php
/** Acesso ao banco de dados com PDO e consultas preparadas. */

/** Retorna a conexão única com o MySQL. */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $c = config('db');
        $dsn = "mysql:host={$c['host']};port={$c['porta']};dbname={$c['nome']};charset=utf8mb4";

        $pdo = new PDO($dsn, $c['usuario'], $c['senha'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        // Mantém NOW() no mesmo fuso horário do PHP.
        $pdo->exec("SET time_zone = '" . date('P') . "'");
    }

    return $pdo;
}

/** Prepara e executa uma consulta. Os valores nunca são concatenados no SQL. */
function consultar(string $sql, array $parametros = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($parametros);
    return $stmt;
}

/** Retorna todas as linhas. */
function buscar_todos(string $sql, array $parametros = []): array
{
    return consultar($sql, $parametros)->fetchAll();
}

/** Retorna a primeira linha ou null. */
function buscar_um(string $sql, array $parametros = []): ?array
{
    return consultar($sql, $parametros)->fetch() ?: null;
}

/** Retorna o valor da primeira coluna da primeira linha. */
function buscar_valor(string $sql, array $parametros = []): mixed
{
    return consultar($sql, $parametros)->fetchColumn();
}

/**
 * Executa um DELETE tratando a integridade referencial:
 * se o registro estiver em uso, mostra um aviso em vez de um erro.
 */
function excluir_com_integridade(string $sql, array $parametros, string $sucesso, string $emUso): void
{
    try {
        $stmt = consultar($sql, $parametros);
        if ($stmt->rowCount() > 0) {
            flash('success', $sucesso);
        } else {
            flash('warning', 'Registro não encontrado.');
        }
    } catch (PDOException $e) {
        if ($e->getCode() !== '23000') { // 23000 = violação de chave estrangeira
            throw $e;
        }
        flash('danger', $emUso);
    }
}

/** Verifica se já existe outro registro com o mesmo valor (tabela e coluna vêm do código). */
function valor_em_uso(string $tabela, string $coluna, string $valor, ?int $ignorarId = null): bool
{
    $sql = "SELECT COUNT(*) FROM {$tabela} WHERE {$coluna} = ? AND id <> ?";
    return (int) buscar_valor($sql, [$valor, $ignorarId ?? 0]) > 0;
}
