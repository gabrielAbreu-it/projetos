<?php
require dirname(__DIR__) . '/includes/init.php';
require APP_ROOT . '/chamados/_funcoes.php';
require __DIR__ . '/_validar.php';
exigir_login();
exigir_post();

$chamado = carregar_chamado(inteiro($_POST, 'chamado_id'));

if (!pode_comentar($chamado)) {
    pagina_erro(403, 'Chamado encerrado', 'Não é possível comentar em um chamado encerrado.');
}

[$dados, $erros] = validar_interacao($_POST);

if ($erros) {
    flash('danger', implode(' ', $erros));
} else {
    consultar(
        'INSERT INTO interacoes (chamado_id, usuario_id, mensagem, interna, tempo_gasto_min, criado_em)
         VALUES (?, ?, ?, ?, ?, NOW())',
        [$chamado['id'], usuario()['id'], $dados['mensagem'], $dados['interna'], (int) $dados['tempo_gasto_min']]
    );
    flash('success', 'Comentário registrado.');
}
redirecionar('chamados/ver.php?id=' . $chamado['id']);
