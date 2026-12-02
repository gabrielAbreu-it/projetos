<?php
require dirname(__DIR__) . '/includes/init.php';
exigir_perfil('admin');
exigir_post();

excluir_com_integridade(
    'DELETE FROM departamentos WHERE id = ?',
    [inteiro($_POST, 'id')],
    'Departamento excluído.',
    'Este departamento possui usuários ou equipamentos vinculados. Mova-os antes ou desative o departamento.'
);
redirecionar('departamentos/index.php');
