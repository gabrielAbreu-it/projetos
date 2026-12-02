<?php
require __DIR__ . '/includes/init.php';
require APP_ROOT . '/chamados/_funcoes.php';
exigir_login();

// O solicitante vê apenas os números dos próprios chamados.
$escopo = eh_equipe() ? '1 = 1' : 'c.solicitante_id = ?';
$parametros = eh_equipe() ? [] : [usuario()['id']];

$n = buscar_um(
    "SELECT COALESCE(SUM(c.status = 'Aberto'), 0) AS abertos,
            COALESCE(SUM(c.status IN ('Em andamento', 'Aguardando')), 0) AS atendimento,
            COALESCE(SUM(c.status NOT IN ('Resolvido', 'Cancelado') AND c.prazo_em < NOW()), 0) AS atrasados,
            COALESCE(SUM(c.status = 'Resolvido'), 0) AS resolvidos
       FROM chamados c WHERE {$escopo}",
    $parametros
);

$pendentes = buscar_todos(
    'SELECT c.id, c.titulo, c.prioridade, c.status, c.prazo_em, s.nome AS solicitante, ' . SQL_FORA_PRAZO . ' AS fora_prazo'
    . SQL_JUNCOES_CHAMADO
    . " WHERE {$escopo} AND c.status NOT IN ('Resolvido', 'Cancelado')
        ORDER BY c.prazo_em LIMIT 8",
    $parametros
);

$cartoes = [
    ['Abertos', $n['abertos'], 'primary', 'bi-inbox', 'status=Aberto'],
    ['Em atendimento', $n['atendimento'], 'info', 'bi-tools', 'status=atendimento'],
    ['Pendentes atrasados', $n['atrasados'], 'danger', 'bi-alarm', 'status=pendentes&prazo=fora'],
    ['Resolvidos', $n['resolvidos'], 'success', 'bi-check-circle', 'status=Resolvido'],
];

$titulo = 'Início';
$menu = 'dashboard';
require APP_ROOT . '/includes/cabecalho.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Olá, <?= e(explode(' ', usuario()['nome'])[0]) ?></h1>
    <a href="<?= e(url('chamados/criar.php')) ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo chamado</a>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($cartoes as [$rotulo, $valor, $cor, $icone, $consulta]): ?>
        <div class="col-6 col-lg-3">
            <a class="card h-100 text-decoration-none" href="<?= e(url('chamados/index.php?' . $consulta)) ?>">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="indicador text-<?= $cor ?>"><?= (int) $valor ?></div>
                        <div class="small text-muted"><?= e($rotulo) ?></div>
                    </div>
                    <i class="bi <?= $icone ?> fs-2 text-<?= $cor ?> opacity-50"></i>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<h2 class="h5">Chamados pendentes por prazo</h2>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Título</th><th>Solicitante</th><th>Prioridade</th><th>Status</th><th>Prazo</th></tr></thead>
            <tbody>
            <?php foreach ($pendentes as $c): ?>
                <tr>
                    <td><?= (int) $c['id'] ?></td>
                    <td><a class="text-decoration-none" href="<?= e(url('chamados/ver.php?id=' . $c['id'])) ?>"><?= e($c['titulo']) ?></a></td>
                    <td><?= e($c['solicitante']) ?></td>
                    <td><?= badge_prioridade($c['prioridade']) ?></td>
                    <td><?= badge_status($c['status']) ?></td>
                    <td class="text-nowrap<?= $c['fora_prazo'] ? ' text-danger fw-semibold' : '' ?>"><?= formatar_data_hora($c['prazo_em']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$pendentes): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Nenhum chamado pendente.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require APP_ROOT . '/includes/rodape.php'; ?>
