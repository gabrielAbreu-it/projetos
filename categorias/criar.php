<?php
require dirname(__DIR__) . '/includes/init.php';
require __DIR__ . '/_validar.php';
exigir_perfil('admin');

$dados = ['nome' => '', 'descricao' => '', 'sla_horas' => 24, 'ativo' => 1];
$erros = [];

if (eh_post()) {
    [$dados, $erros] = validar_categoria($_POST);
    if (!$erros) {
        consultar(
            'INSERT INTO categorias (nome, descricao, sla_horas, ativo) VALUES (?, ?, ?, ?)',
            parametros_categoria($dados)
        );
        flash('success', 'Categoria cadastrada.');
        redirecionar('categorias/index.php');
    }
}

$titulo = 'Nova categoria';
$menu = 'categorias';
require APP_ROOT . '/includes/cabecalho.php';
echo '<h1 class="h3 mb-3">Nova categoria</h1>';
require __DIR__ . '/_form.php';
require APP_ROOT . '/includes/rodape.php';
