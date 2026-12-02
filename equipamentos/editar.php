<?php
require dirname(__DIR__) . '/includes/init.php';
require __DIR__ . '/_validar.php';
exigir_perfil('admin', 'tecnico');

$id = inteiro($_GET, 'id');
$dados = buscar_um('SELECT * FROM equipamentos WHERE id = ?', [$id]) ?? nao_encontrado();
$dados['valor'] = $dados['valor'] === null ? '' : number_format((float) $dados['valor'], 2, ',', '.');
$erros = [];

if (eh_post()) {
    [$dados, $erros] = validar_equipamento($_POST, $id);
    if (!$erros) {
        consultar(
            'UPDATE equipamentos SET departamento_id = ?, patrimonio = ?, tipo = ?, marca = ?, modelo = ?,
                    data_aquisicao = ?, valor = ?, status = ?
              WHERE id = ?',
            [...parametros_equipamento($dados), $id]
        );
        flash('success', 'Equipamento atualizado.');
        redirecionar('equipamentos/index.php');
    }
}

$titulo = 'Editar equipamento';
$menu = 'equipamentos';
require APP_ROOT . '/includes/cabecalho.php';
echo '<h1 class="h3 mb-3">Editar equipamento</h1>';
require __DIR__ . '/_form.php';
require APP_ROOT . '/includes/rodape.php';
