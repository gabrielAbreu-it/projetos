<?php
require dirname(__DIR__) . '/includes/init.php';
exigir_perfil('admin');
exigir_post();

excluir_com_integridade(
    'DELETE FROM categorias WHERE id = ?',
    [inteiro($_POST, 'id')],
    'Categoria excluída.',
    'Esta categoria já foi usada em chamados e não pode ser excluída. Desative-a.'
);
redirecionar('categorias/index.php');
