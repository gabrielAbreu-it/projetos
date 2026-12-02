<?php
/** Cria as tabelas e a carga inicial na primeira execução (banco vazio). */
$h = getenv('DB_HOST'); $p = getenv('DB_PORT') ?: '3306'; $n = getenv('DB_NAME');
$u = getenv('DB_USER'); $s = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$pdo = null;
for ($i = 0; $i < 30 && !$pdo; $i++) {
    try {
        $pdo = new PDO("mysql:host=$h;port=$p;dbname=$n;charset=utf8mb4", $u, $s, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    } catch (PDOException $e) { fwrite(STDERR, "aguardando banco...\n"); sleep(2); }
}
if (!$pdo) { fwrite(STDERR, "sem conexao com o banco\n"); exit(0); }
if ($pdo->query("SHOW TABLES LIKE 'usuarios'")->fetch()) { echo "banco ja carregado\n"; exit(0); }
$pdo->exec("SET time_zone = '-03:00'");
foreach (['01_estrutura.sql', '02_carga_inicial.sql'] as $arq) {
    $sql = file_get_contents(__DIR__ . '/../database/' . $arq);
    $sql = preg_replace('/^\s*(CREATE DATABASE|USE)\b.*$/mi', '', $sql);
    $pdo->exec($sql);
    echo "importado $arq\n";
}
