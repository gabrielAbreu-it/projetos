<?php
require dirname(__DIR__) . '/includes/init.php';
require __DIR__ . '/_consultas.php';
exigir_perfil('admin', 'tecnico');

$f = filtros_relatorio($_GET);
$geral = resumo_geral($f);
$porStatus = resumo_por('status', $f);
$tabelas = [
    'Por categoria'    => resumo_por('categoria', $f),
    'Por técnico'      => resumo_por('tecnico', $f),
    'Por departamento' => resumo_por('departamento', $f),
];
$departamentos = array_column(buscar_todos('SELECT id, nome FROM departamentos ORDER BY nome'), 'nome', 'id');

$total = (int) $geral['total'];
$sla = percentual((int) $geral['no_prazo'], (int) $geral['resolvidos']);

$titulo = 'Relatórios';
$menu = 'relatorios';
require APP_ROOT . '/includes/cabecalho.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Relatório consolidado</h1>
    <a href="<?= e(url('relatorios/consolidado_pdf.php?' . http_build_query(array_filter($f['valores'])))) ?>"
       class="btn btn-outline-danger" target="_blank" rel="noopener"><i class="bi bi-file-earmark-pdf"></i> Gerar PDF</a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form class="row g-2" method="get">
            <div class="col-md-3">
                <label class="form-label small" for="de">De</label>
                <input type="date" class="form-control" id="de" name="de" value="<?= e($f['valores']['de']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small" for="ate">Até</label>
                <input type="date" class="form-control" id="ate" name="ate" value="<?= e($f['valores']['ate']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small" for="departamento_id">Departamento</label>
                <select class="form-select" id="departamento_id" name="departamento_id">
                    <option value="">Todos</option>
                    <?= opcoes_select($departamentos, $f['valores']['departamento_id']) ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100" type="submit"><i class="bi bi-funnel"></i> Aplicar</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-3">
    <?php foreach ([
        ['Total de chamados', $total, 'primary'],
        ['Resolvidos', (int) $geral['resolvidos'], 'success'],
        ['SLA cumprido', $geral['resolvidos'] ? $sla . '%' : '—', 'info'],
        ['Tempo médio de solução', formatar_horas($geral['media_horas']), 'warning'],
    ] as [$rotulo, $valor, $cor]): ?>
        <div class="col-6 col-lg-3">
            <div class="card h-100 border-top border-4 border-<?= $cor ?>">
                <div class="card-body">
                    <div class="indicador"><?= e($valor) ?></div>
                    <div class="small text-muted"><?= e($rotulo) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card mb-3">
    <div class="card-body">
        <h2 class="h5">Distribuição por status</h2>
        <?php foreach ($porStatus as $linha): ?>
            <?php $p = percentual((int) $linha['total'], $total); ?>
            <div class="row align-items-center g-2 mb-2">
                <div class="col-4 col-md-2 small"><?= e($linha['grupo']) ?></div>
                <div class="col">
                    <div class="progress" role="progressbar" aria-label="<?= e($linha['grupo']) ?>" aria-valuenow="<?= $p ?>" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar" style="width: <?= $p ?>%"></div>
                    </div>
                </div>
                <div class="col-3 col-md-2 small text-end"><?= (int) $linha['total'] ?> (<?= $p ?>%)</div>
            </div>
        <?php endforeach; ?>
        <?php if (!$porStatus): ?><p class="text-muted mb-0">Nenhum chamado no período.</p><?php endif; ?>
    </div>
</div>

<?php foreach ($tabelas as $nomeTabela => $linhas): ?>
    <div class="card mb-3">
        <div class="card-body pb-0"><h2 class="h5"><?= e($nomeTabela) ?></h2></div>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead><tr>
                    <th><?= e(mb_convert_case(str_replace('Por ', '', $nomeTabela), MB_CASE_TITLE)) ?></th>
                    <th class="text-end">Total</th><th class="text-end">Resolvidos</th><th class="text-end">Pendentes</th>
                    <th class="text-end">Cancelados</th><th class="text-end">SLA cumprido</th>
                    <th class="text-end">Tempo médio</th><th class="text-end">Horas trabalhadas</th>
                </tr></thead>
                <tbody>
                <?php foreach ($linhas as $l): ?>
                    <tr>
                        <td><?= e($l['grupo']) ?></td>
                        <td class="text-end"><?= (int) $l['total'] ?></td>
                        <td class="text-end"><?= (int) $l['resolvidos'] ?></td>
                        <td class="text-end"><?= (int) $l['pendentes'] ?></td>
                        <td class="text-end"><?= (int) $l['cancelados'] ?></td>
                        <td class="text-end"><?= $l['resolvidos'] ? percentual((int) $l['no_prazo'], (int) $l['resolvidos']) . '%' : '—' ?></td>
                        <td class="text-end text-nowrap"><?= formatar_horas($l['media_horas']) ?></td>
                        <td class="text-end text-nowrap"><?= formatar_horas($l['minutos'] / 60) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$linhas): ?>
                    <tr><td colspan="8" class="text-center text-muted py-3">Sem dados no período.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endforeach; ?>

<p class="small text-muted">SLA cumprido: percentual dos chamados resolvidos dentro do prazo. Tempo médio: da abertura até a solução, em horas corridas.</p>
<?php require APP_ROOT . '/includes/rodape.php'; ?>
