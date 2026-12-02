<?php
require __DIR__ . '/includes/init.php';

exigir_post();
encerrar_sessao();

session_start();
session_regenerate_id(true);
flash('success', 'Você saiu do sistema.');
redirecionar('login.php');
