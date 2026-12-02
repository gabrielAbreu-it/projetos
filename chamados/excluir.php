<?php
require dirname(__DIR__) . '/includes/init.php';
exigir_perfil('admin');
exigir_post();

// As interações são removidas junto (ON DELETE CASCADE).
excluir_com_integridade(
    'DELETE FROM chamados WHERE id = ?',
    [inteiro($_POST, 'id')],
    'Chamado excluído.',
    'Não foi possível excluir o chamado.'
);
redirecionar('chamados/index.php');
