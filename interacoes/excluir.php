<?php
require dirname(__DIR__) . '/includes/init.php';
require APP_ROOT . '/chamados/_funcoes.php';
exigir_login();
exigir_post();

$id = inteiro($_POST, 'id');
$interacao = buscar_um('SELECT * FROM interacoes WHERE id = ?', [$id]) ?? nao_encontrado();
$chamado = carregar_chamado((int) $interacao['chamado_id']);

if (!pode_alterar_interacao($interacao, $chamado)) {
    pagina_erro(403, 'Acesso negado', 'Você não pode excluir este comentário.');
}

excluir_com_integridade(
    'DELETE FROM interacoes WHERE id = ?',
    [$id],
    'Comentário excluído.',
    'Não foi possível excluir o comentário.'
);
redirecionar('chamados/ver.php?id=' . $chamado['id']);
