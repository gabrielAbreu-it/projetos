<?php
/** Configuração segura da sessão PHP. */

function iniciar_sessao(): void
{
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    ini_set('session.use_strict_mode', '1');   // recusa IDs de sessão não criados pelo servidor
    ini_set('session.use_only_cookies', '1');  // o ID nunca trafega pela URL

    session_name('HELPDESKSESSID');
    session_set_cookie_params([
        'lifetime' => 0,          // o cookie expira ao fechar o navegador
        'path'     => '/',
        'secure'   => $https,     // só trafega em HTTPS quando disponível
        'httponly' => true,       // inacessível ao JavaScript
        'samesite' => 'Lax',      // reduz o risco de CSRF
    ]);
    session_start();

    // Encerra a sessão após um período sem atividade.
    $limite = (int) config('sessao_inatividade');
    if (isset($_SESSION['usuario_id'], $_SESSION['ultima_atividade'])
        && time() - $_SESSION['ultima_atividade'] > $limite) {
        encerrar_sessao();
        session_start();
        session_regenerate_id(true);
        flash('warning', 'Sua sessão expirou por inatividade. Entre novamente.');
    }
    $_SESSION['ultima_atividade'] = time();
}

/** Apaga os dados, o cookie e o arquivo da sessão. */
function encerrar_sessao(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 3600,
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'secure'   => $p['secure'],
            'httponly' => $p['httponly'],
            'samesite' => $p['samesite'],
        ]);
    }
    session_destroy();
}
