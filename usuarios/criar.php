<?php
require dirname(__DIR__) . '/includes/init.php';
require __DIR__ . '/_validar.php';
exigir_perfil('admin');

$dados = ['nome' => '', 'email' => '', 'departamento_id' => 0, 'perfil' => 'solicitante', 'ativo' => 1];
$erros = [];

if (eh_post()) {
    [$dados, $erros] = validar_usuario($_POST);
    if (!$erros) {
        consultar(
            'INSERT INTO usuarios (departamento_id, nome, email, senha_hash, perfil, ativo) VALUES (?, ?, ?, ?, ?, ?)',
            [
                $dados['departamento_id'], $dados['nome'], $dados['email'],
                password_hash($dados['senha'], PASSWORD_DEFAULT),
                $dados['perfil'], $dados['ativo'],
            ]
        );
        flash('success', 'Usuário cadastrado.');
        redirecionar('usuarios/index.php');
    }
}

$titulo = 'Novo usuário';
$menu = 'usuarios';
require APP_ROOT . '/includes/cabecalho.php';
echo '<h1 class="h3 mb-3">Novo usuário</h1>';
require __DIR__ . '/_form.php';
require APP_ROOT . '/includes/rodape.php';
