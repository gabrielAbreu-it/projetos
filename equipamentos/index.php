<?php
require dirname(__DIR__) . '/includes/init.php';
require __DIR__ . '/_filtros.php';
exigir_perfil('admin', 'tecnico');

$f = filtros_equipamentos($_GET);
$v = $f['valores'];

$pag = paginar((int) buscar_valor("SELECT COUNT(*) FROM equipamentos e {$f['where']}", $f['parametros']));
$equipamentos = buscar_todos(
    "SELECT e.*, d.sigla,
            (SELECT COUNT(*) FROM chamados c WHERE c.equipamento_id = e.id) AS total_chamados
       FROM equipamentos e
       JOIN departamentos d ON d.id = e.departamento_id
       {$f['where']}
      ORDER BY e.patrimonio
      LIMIT {$pag['limite']} OFFSET {$pag['inicio']}",
    $f['parametros']
);
$departamentos = array_column(buscar_todos('SELECT id, nome FROM departamentos ORDER BY nome'), 'nome', 'id');
$consultaPdf = http_build_query(array_filter($v));

$titulo = 'Equipamentos';
$menu = 'equipamentos';
require APP_ROOT . '/includes/cabecalho.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Equipamentos</h1>
    <div>
        <a href="<?= e(url('relatorios/equipamentos_pdf.php?' . $consultaPdf)) ?>" class="btn btn-outline-danger" target="_blank" rel="noopener">
            <i class="bi bi-file-earmark-pdf"></i> Gerar PDF
        </a>
        <a href="<?= e(url('equipamentos/criar.php')) ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo equipamento</a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form class="row g-2" method="get">
            <div class="col-md-4">
                <label class="form-label small" for="q">Patrimônio, marca ou modelo</label>
                <input type="search" class="form-control" id="q" name="q" value="<?= e($v['q']) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label small" for="tipo">Tipo</label>
                <select class="form-select" id="tipo" name="tipo">
                    <option value="">Todos</option>
                    <?= opcoes_select(lista_para_opcoes(TIPOS_EQUIPAMENTO), $v['tipo']) ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small" for="status">Situação</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Todas</option>
                    <?= opcoes_select(lista_para_opcoes(STATUS_EQUIPAMENTO), $v['status']) ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small" for="departamento_id">Departamento</label>
                <select class="form-select" id="departamento_id" name="departamento_id">
                    <option value="">Todos</option>
                    <?= opcoes_select($departamentos, $v['departamento_id']) ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small" for="adquirido_de">Adquirido de</label>
                <input type="date" class="form-control" id="adquirido_de" name="adquirido_de" value="<?= e($v['adquirido_de']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small" for="adquirido_ate">Adquirido até</label>
                <input type="date" class="form-control" id="adquirido_ate" name="adquirido_ate" value="<?= e($v['adquirido_ate']) ?>">
            </div>
            <div class="col-md-6 d-flex align-items-end justify-content-md-end gap-2">
                <a href="<?= e(url('equipamentos/index.php')) ?>" class="btn btn-outline-secondary">Limpar</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Filtrar</button>
            </div>
        </form>
    </div>
</div>

<p class="text-muted small"><?= $pag['total'] ?> equipamento(s) encontrado(s)</p>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Patrimônio</th><th>Tipo</th><th>Marca / modelo</th><th>Depto.</th><th>Aquisição</th><th>Valor</th><th>Chamados</th><th>Situação</th><th class="acoes">Ações</th></tr></thead>
            <tbody>
            <?php foreach ($equipamentos as $eq): ?>
                <tr>
                    <td class="fw-semibold text-nowrap"><?= e($eq['patrimonio']) ?></td>
                    <td><?= e($eq['tipo']) ?></td>
                    <td><?= e($eq['marca'] . ' ' . $eq['modelo']) ?></td>
                    <td><?= e($eq['sigla']) ?></td>
                    <td><?= formatar_data($eq['data_aquisicao']) ?></td>
                    <td class="text-nowrap"><?= formatar_moeda($eq['valor']) ?></td>
                    <td><?= (int) $eq['total_chamados'] ?></td>
                    <td><?= badge_status($eq['status']) ?></td>
                    <td class="acoes">
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('equipamentos/editar.php?id=' . $eq['id'])) ?>" title="Editar" aria-label="Editar"><i class="bi bi-pencil"></i></a>
                        <?php if (tem_perfil('admin')): ?>
                            <?= botao_excluir('equipamentos/excluir.php', (int) $eq['id'], "o equipamento {$eq['patrimonio']}") ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$equipamentos): ?>
                <tr><td colspan="9" class="text-center text-muted py-4">Nenhum equipamento encontrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= links_paginacao($pag) ?></div>
<?php require APP_ROOT . '/includes/rodape.php'; ?>
