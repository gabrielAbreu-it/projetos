<?php
require dirname(__DIR__) . '/includes/init.php';
require __DIR__ . '/_funcoes.php';
exigir_login();

$id = inteiro($_GET, 'id');
$c = carregar_chamado($id);

// Notas internas ficam ocultas para o solicitante.
$filtroInterno = eh_equipe() ? '' : 'AND i.interna = 0';
$interacoes = buscar_todos(
    "SELECT i.*, u.nome AS autor, u.perfil
       FROM interacoes i JOIN usuarios u ON u.id = i.usuario_id
      WHERE i.chamado_id = ? {$filtroInterno}
      ORDER BY i.criado_em, i.id",
    [$id]
);
$minutos = array_sum(array_column($interacoes, 'tempo_gasto_min'));

$titulo = "Chamado #{$id}";
$menu = 'chamados';
require APP_ROOT . '/includes/cabecalho.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h3 mb-1">#<?= $id ?> · <?= e($c['titulo']) ?></h1>
        <?= badge_status($c['status']) ?> <?= badge_prioridade($c['prioridade']) ?>
        <?php if ($c['fora_prazo']): ?><?= badge('Fora do prazo', 'danger') ?><?php endif; ?>
    </div>
    <div>
        <a href="<?= e(url('chamados/index.php')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Voltar</a>
        <?php if (pode_editar_chamado($c)): ?>
            <a href="<?= e(url('chamados/editar.php?id=' . $id)) ?>" class="btn btn-primary"><i class="bi bi-pencil"></i> Editar</a>
        <?php endif; ?>
        <?php if (tem_perfil('admin')): ?>
            <?= botao_excluir('chamados/excluir.php', $id, "o chamado #{$id} e todo o seu histórico", 'Excluir') ?>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body">
                <h2 class="h5">Descrição</h2>
                <p class="mensagem mb-0"><?= e($c['descricao']) ?></p>
            </div>
        </div>

        <h2 class="h5">Histórico de atendimento</h2>
        <?php foreach ($interacoes as $i): ?>
            <div class="card mb-2<?= $i['interna'] ? ' bg-warning-subtle' : '' ?>" id="interacao-<?= (int) $i['id'] ?>">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div class="small">
                            <strong><?= e($i['autor']) ?></strong>
                            <span class="text-muted">· <?= formatar_data_hora($i['criado_em']) ?></span>
                            <?php if ($i['atualizado_em']): ?><span class="text-muted">(editado)</span><?php endif; ?>
                            <?php if ($i['interna']): ?><?= badge('Nota interna', 'warning') ?><?php endif; ?>
                            <?php if (eh_equipe() && $i['tempo_gasto_min']): ?><?= badge($i['tempo_gasto_min'] . ' min', 'light') ?><?php endif; ?>
                        </div>
                        <?php if (pode_alterar_interacao($i, $c)): ?>
                            <div class="acoes">
                                <a class="btn btn-sm btn-outline-primary" href="<?= e(url('interacoes/editar.php?id=' . $i['id'])) ?>" title="Editar comentário" aria-label="Editar comentário"><i class="bi bi-pencil"></i></a>
                                <?= botao_excluir('interacoes/excluir.php', (int) $i['id'], 'este comentário') ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <p class="mensagem mb-1 mt-1"><?= e($i['mensagem']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (!$interacoes): ?>
            <p class="text-muted">Nenhuma interação registrada.</p>
        <?php endif; ?>

        <?php if (pode_comentar($c)): ?>
            <div class="card mt-3">
                <div class="card-body">
                    <form method="post" action="<?= e(url('interacoes/criar.php')) ?>" class="row g-2">
                        <?= campo_csrf() ?>
                        <input type="hidden" name="chamado_id" value="<?= $id ?>">
                        <div class="col-12">
                            <label for="mensagem" class="form-label">Novo comentário</label>
                            <textarea class="form-control" id="mensagem" name="mensagem" rows="3" maxlength="5000" required></textarea>
                        </div>
                        <?php if (eh_equipe()): ?>
                            <div class="col-sm-4">
                                <label for="tempo_gasto_min" class="form-label small">Tempo gasto (minutos)</label>
                                <input type="number" class="form-control" id="tempo_gasto_min" name="tempo_gasto_min" min="0" max="1440" value="0">
                            </div>
                            <div class="col-sm-8 d-flex align-items-end">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="interna" name="interna" value="1">
                                    <label class="form-check-label" for="interna">Nota interna (o solicitante não vê)</label>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="col-12"><button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Registrar</button></div>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-secondary mt-3">Chamado encerrado. Abra um novo chamado se o problema voltar.</div>
        <?php endif; ?>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h2 class="h5">Informações</h2>
                <dl class="mb-0">
                    <?php
                    $informacoes = [
                        'Solicitante'  => $c['solicitante'] . ' (' . $c['departamento'] . ')',
                        'Técnico'      => $c['tecnico'] ?? 'Não atribuído',
                        'Categoria'    => $c['categoria'],
                        'Equipamento'  => $c['patrimonio'] ? "{$c['patrimonio']} · {$c['marca']} {$c['modelo']}" : '—',
                        'Aberto em'    => formatar_data_hora($c['aberto_em']),
                        'Prazo (SLA)'  => formatar_data_hora($c['prazo_em']),
                        'Resolvido em' => formatar_data_hora($c['resolvido_em']),
                    ];
                    if (eh_equipe()) {
                        $informacoes['Tempo trabalhado'] = $minutos . ' min';
                    }
                    ?>
                    <?php foreach ($informacoes as $rotulo => $valor): ?>
                        <dt class="small text-muted fw-normal"><?= e($rotulo) ?></dt>
                        <dd><?= e($valor) ?></dd>
                    <?php endforeach; ?>
                </dl>
            </div>
        </div>
    </div>
</div>
<?php require APP_ROOT . '/includes/rodape.php'; ?>
