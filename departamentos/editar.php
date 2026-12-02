<?php
require dirname(__DIR__) . '/includes/init.php';
require __DIR__ . '/_validar.php';
exigir_perfil('admin');

$id = inteiro($_GET, 'id');
$dados = buscar_um('SELECT * FROM departamentos WHERE id = ?', [$id]) ?? nao_encontrado();
$erros = [];

if (eh_post()) {
    [$dados, $erros] = validar_departamento($_POST, $id);
    if (!$erros) {
        consultar(
            'UPDATE departamentos SET nome = ?, sigla = ?, localizacao = ?, ramal = ?, ativo = ? WHERE id = ?',
            [...parametros_departamento($dados), $id]
        );
        flash('success', 'Departamento atualizado.');
        redirecionar('departamentos/index.php');
    }
}

$titulo = 'Editar departamento';
$menu = 'departamentos';
require APP_ROOT . '/includes/cabecalho.php';
echo '<h1 class="h3 mb-3">Editar departamento</h1>';
require __DIR__ . '/_form.php';
require APP_ROOT . '/includes/rodape.php';
