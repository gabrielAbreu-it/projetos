<?php
/**
 * Configurações do sistema.
 * Os valores padrão funcionam no XAMPP (usuário root sem senha).
 * Ajuste a seção "db" conforme o MySQL do seu ambiente.
 */
return [
    'db' => [
        'host'    => getenv('DB_HOST') ?: '127.0.0.1',
        'porta'   => getenv('DB_PORT') ?: '3306',
        'nome'    => getenv('DB_NAME') ?: 'helpdesk',
        'usuario' => getenv('DB_USER') ?: 'root',
        'senha'   => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
    ],

    'fuso_horario'       => 'America/Sao_Paulo',
    'sessao_inatividade' => 1800, // segundos sem uso até encerrar a sessão
    'max_tentativas'     => 5,    // falhas de login antes do bloqueio
    'minutos_bloqueio'   => 15,
    'itens_por_pagina'   => 10,

    // Deixe false em apresentação/produção. true mostra os detalhes dos erros.
    'debug' => false,
];
