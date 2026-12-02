<?php
require dirname(__DIR__) . '/includes/init.php';
require __DIR__ . '/_validar.php';
exigir_perfil('admin');

$id = inteiro($_GET, 'id');
$dados = buscar_um('SELECT * FROM categorias WHERE id = ?', [$id]) ?? nao_encontrado();
$erros = [];

if (eh_post()) {
    [$dados, $erros] = validar_categoria($_POST, $id);
    if (!$erros) {
        consultar(
            'UPDATE categorias SET nome = ?, descricao = ?, sla_horas = ?, ativo = ? WHERE id = ?',
            [...parametros_categoria($dados), $id]
        );
        flash('success', 'Categoria atualizada.');
        redirecionar('categorias/index.php');
    }
}

$titulo = 'Editar categoria';
$menu = 'categorias';
require APP_ROOT . '/includes/cabecalho.php';
echo '<h1 class="h3 mb-3">Editar categoria</h1>';
require __DIR__ . '/_form.php';
require APP_ROOT . '/includes/rodape.php';
