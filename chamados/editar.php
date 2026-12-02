<?php
require dirname(__DIR__) . '/includes/init.php';
require __DIR__ . '/_funcoes.php';
require __DIR__ . '/_validar.php';
exigir_login();

$id = inteiro($_GET, 'id');
$atual = carregar_chamado($id);

if (!pode_editar_chamado($atual)) {
    pagina_erro(403, 'Edição não permitida', 'Este chamado já está em atendimento. Registre um comentário no histórico.');
}

$dados = $atual;
$erros = [];

if (eh_post()) {
    [$dados, $erros] = validar_chamado($_POST, $atual);
    if (!$erros) {
        db()->beginTransaction();

        consultar(
            'UPDATE chamados SET solicitante_id = ?, tecnico_id = ?, categoria_id = ?, equipamento_id = ?,
                    titulo = ?, descricao = ?, prioridade = ?, status = ?,
                    resolvido_em = IF(? = 1, COALESCE(resolvido_em, NOW()), NULL)
              WHERE id = ?',
            [
                $dados['solicitante_id'], $dados['tecnico_id'] ?: null, $dados['categoria_id'],
                $dados['equipamento_id'] ?: null, $dados['titulo'], $dados['descricao'],
                $dados['prioridade'], $dados['status'],
                $dados['status'] === 'Resolvido' ? 1 : 0,
                $id,
            ]
        );

        // Se a categoria mudou, o prazo é recalculado a partir da abertura.
        if ($dados['categoria_id'] !== (int) $atual['categoria_id']) {
            consultar(
                'UPDATE chamados SET prazo_em = DATE_ADD(aberto_em, INTERVAL ? HOUR) WHERE id = ?',
                [sla_da_categoria($dados['categoria_id']), $id]
            );
        }

        db()->commit();
        flash('success', 'Chamado atualizado.');
        redirecionar('chamados/ver.php?id=' . $id);
    }
}

$titulo = "Editar chamado #{$id}";
$menu = 'chamados';
require APP_ROOT . '/includes/cabecalho.php';
echo '<h1 class="h3 mb-3">Editar chamado #' . $id . '</h1>';
require __DIR__ . '/_form.php';
require APP_ROOT . '/includes/rodape.php';
