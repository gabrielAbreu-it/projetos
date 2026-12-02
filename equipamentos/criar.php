<?php
require dirname(__DIR__) . '/includes/init.php';
require __DIR__ . '/_validar.php';
exigir_perfil('admin', 'tecnico');

$dados = [
    'patrimonio' => '', 'tipo' => '', 'marca' => '', 'modelo' => '', 'departamento_id' => 0,
    'data_aquisicao' => '', 'valor' => '', 'status' => 'Em uso',
];
$erros = [];

if (eh_post()) {
    [$dados, $erros] = validar_equipamento($_POST);
    if (!$erros) {
        consultar(
            'INSERT INTO equipamentos (departamento_id, patrimonio, tipo, marca, modelo, data_aquisicao, valor, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            parametros_equipamento($dados)
        );
        flash('success', 'Equipamento cadastrado.');
        redirecionar('equipamentos/index.php');
    }
}

$titulo = 'Novo equipamento';
$menu = 'equipamentos';
require APP_ROOT . '/includes/cabecalho.php';
echo '<h1 class="h3 mb-3">Novo equipamento</h1>';
require __DIR__ . '/_form.php';
require APP_ROOT . '/includes/rodape.php';
