<?php
/**
 * Ponto de partida de todas as páginas: carrega configurações,
 * funções, sessão e o usuário autenticado.
 */
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));

$config = require APP_ROOT . '/config/config.php';

date_default_timezone_set($config['fuso_horario']);
error_reporting(E_ALL);
ini_set('display_errors', $config['debug'] ? '1' : '0');

require APP_ROOT . '/includes/constantes.php';
require APP_ROOT . '/includes/funcoes.php';
require APP_ROOT . '/includes/db.php';
require APP_ROOT . '/includes/sessao.php';
require APP_ROOT . '/includes/csrf.php';
require APP_ROOT . '/includes/auth.php';

// Qualquer erro não tratado é registrado no log e vira uma página amigável.
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    $detalhe = config('debug') ? $e->getMessage() : 'Verifique a conexão com o banco de dados e tente novamente.';
    pagina_erro(500, 'Erro interno', $detalhe);
});

// Cabeçalhos básicos de segurança
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

iniciar_sessao();

// Todo formulário enviado por POST precisa de um token CSRF válido.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    validar_csrf();
}

carregar_usuario_da_sessao();
