<?php
require dirname(__DIR__) . '/includes/init.php';
exigir_perfil('admin');
exigir_post();

excluir_com_integridade(
    'DELETE FROM equipamentos WHERE id = ?',
    [inteiro($_POST, 'id')],
    'Equipamento excluído.',
    'Este equipamento possui chamados vinculados. Altere a situação para "Baixado".'
);
redirecionar('equipamentos/index.php');
