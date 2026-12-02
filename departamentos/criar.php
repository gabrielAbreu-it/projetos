<?php
require dirname(__DIR__) . '/includes/init.php';
require __DIR__ . '/_validar.php';
exigir_perfil('admin');

$dados = ['nome' => '', 'sigla' => '', 'localizacao' => '', 'ramal' => '', 'ativo' => 1];
$erros = [];

if (eh_post()) {
    [$dados, $erros] = validar_departamento($_POST);
    if (!$erros) {
        consultar(
            'INSERT INTO departamentos (nome, sigla, localizacao, ramal, ativo) VALUES (?, ?, ?, ?, ?)',
            parametros_departamento($dados)
        );
        flash('success', 'Departamento cadastrado.');
        redirecionar('departamentos/index.php');
    }
}

$titulo = 'Novo departamento';
$menu = 'departamentos';
require APP_ROOT . '/includes/cabecalho.php';
echo '<h1 class="h3 mb-3">Novo departamento</h1>';
require __DIR__ . '/_form.php';
require APP_ROOT . '/includes/rodape.php';
