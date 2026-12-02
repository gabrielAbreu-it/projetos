<?php
require dirname(__DIR__) . '/includes/init.php';
require __DIR__ . '/_validar.php';
exigir_login();

$dados = [
    'titulo' => '', 'descricao' => '', 'categoria_id' => 0, 'equipamento_id' => 0, 'prioridade' => 'Média',
    'solicitante_id' => usuario()['id'], 'tecnico_id' => 0, 'status' => 'Aberto',
];
$erros = [];

if (eh_post()) {
    [$dados, $erros] = validar_chamado($_POST);
    if (!$erros) {
        // O prazo é calculado pelo banco: abertura + SLA da categoria.
        consultar(
            "INSERT INTO chamados (solicitante_id, tecnico_id, categoria_id, equipamento_id, titulo, descricao,
                                   prioridade, status, aberto_em, prazo_em, resolvido_em)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL ? HOUR),
                     IF(? = 1, NOW(), NULL))",
            [
                $dados['solicitante_id'], $dados['tecnico_id'] ?: null, $dados['categoria_id'],
                $dados['equipamento_id'] ?: null, $dados['titulo'], $dados['descricao'],
                $dados['prioridade'], $dados['status'],
                sla_da_categoria($dados['categoria_id']),
                $dados['status'] === 'Resolvido' ? 1 : 0,
            ]
        );
        $novoId = (int) db()->lastInsertId();
        flash('success', "Chamado #{$novoId} aberto.");
        redirecionar('chamados/ver.php?id=' . $novoId);
    }
}

$titulo = 'Novo chamado';
$menu = 'chamados';
require APP_ROOT . '/includes/cabecalho.php';
echo '<h1 class="h3 mb-3">Novo chamado</h1>';
require __DIR__ . '/_form.php';
require APP_ROOT . '/includes/rodape.php';
