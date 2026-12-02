<?php
require dirname(__DIR__) . '/includes/init.php';
exigir_perfil('admin');
exigir_post();

$id = inteiro($_POST, 'id');

if ($id === usuario()['id']) {
    flash('danger', 'Você não pode excluir o seu próprio usuário.');
} else {
    excluir_com_integridade(
        'DELETE FROM usuarios WHERE id = ?',
        [$id],
        'Usuário excluído.',
        'Este usuário possui chamados ou interações registradas. Para preservar o histórico, desative-o.'
    );
}
redirecionar('usuarios/index.php');
