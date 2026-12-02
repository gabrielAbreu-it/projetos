<?php
/** Proteção contra CSRF (requisições forjadas por outros sites). */

function token_csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function campo_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(token_csrf()) . '">';
}

function validar_csrf(): void
{
    $enviado = texto($_POST, 'csrf');
    if ($enviado === '' || !hash_equals(token_csrf(), $enviado)) {
        pagina_erro(403, 'Formulário expirado', 'Volte à página anterior, atualize-a e envie novamente.');
    }
}
