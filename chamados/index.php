<?php
require dirname(__DIR__) . '/includes/init.php';
require __DIR__ . '/_filtros.php';
exigir_login();

$f = filtros_chamados($_GET);
$v = $f['valores'];

$ordens = [
    'recentes' => ['Mais recentes', 'c.aberto_em DESC'],
    'antigos'  => ['Mais antigos', 'c.aberto_em ASC'],
    'prazo'    => ['Prazo mais próximo', 'c.prazo_em ASC'],
    'urgentes' => ['Maior prioridade', "FIELD(c.prioridade, 'Crítica', 'Alta', 'Média', 'Baixa'), c.prazo_em"],
];
$ordem = opcao($_GET, 'ordem', array_keys($ordens)) ?: 'recentes';

$pag = paginar((int) buscar_valor('SELECT COUNT(*)' . SQL_JUNCOES_CHAMADO . " {$f['where']}", $f['parametros']));
$chamados = buscar_todos(
    'SELECT c.id, c.titulo, c.prioridade, c.status, c.aberto_em, c.prazo_em,
            s.nome AS solicitante, d.sigla, cat.nome AS categoria, t.nome AS tecnico, '
    . SQL_FORA_PRAZO . ' AS fora_prazo'
    . SQL_JUNCOES_CHAMADO
    . " {$f['where']}
      ORDER BY {$ordens[$ordem][1]}, c.id DESC
      LIMIT {$pag['limite']} OFFSET {$pag['inicio']}",
    $f['parametros']
);

$categorias = array_column(buscar_todos('SELECT id, nome FROM categorias ORDER BY nome'), 'nome', 'id');
$departamentos = array_column(buscar_todos('SELECT id, nome FROM departamentos ORDER BY nome'), 'nome', 'id');
$tecnicos = array_column(
    buscar_todos("SELECT id, nome FROM usuarios WHERE perfil IN ('admin', 'tecnico')
                      OR id IN (SELECT tecnico_id FROM chamados) ORDER BY nome"),
    'nome',
    'id'
);
$consultaPdf = http_build_query(array_filter($v) + ['ordem' => $ordem]);
$filtrando = array_filter($v) !== [];

$titulo = 'Chamados';
$menu = 'chamados';
require APP_ROOT . '/includes/cabecalho.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0"><?= eh_equipe() ? 'Chamados' : 'Meus chamados' ?></h1>
    <div>
        <a href="<?= e(url('relatorios/chamados_pdf.php?' . $consultaPdf)) ?>" class="btn btn-outline-danger" target="_blank" rel="noopener">
            <i class="bi bi-file-earmark-pdf"></i> Gerar PDF
        </a>
        <a href="<?= e(url('chamados/criar.php')) ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo chamado</a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form class="row g-2" method="get">
            <div class="col-md-6">
                <label class="form-label small" for="q">Buscar por título, descrição, solicitante ou número</label>
                <input type="search" class="form-control" id="q" name="q" value="<?= e($v['q']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Todos</option>
                    <?= opcoes_select(['pendentes' => 'Pendentes (não encerrados)', 'atendimento' => 'Em atendimento ou aguardando'] + lista_para_opcoes(STATUS_CHAMADO), $v['status']) ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small" for="prioridade">Prioridade</label>
                <select class="form-select" id="prioridade" name="prioridade">
                    <option value="">Todas</option>
                    <?= opcoes_select(lista_para_opcoes(PRIORIDADES), $v['prioridade']) ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small" for="categoria_id">Categoria</label>
                <select class="form-select" id="categoria_id" name="categoria_id">
                    <option value="">Todas</option>
                    <?= opcoes_select($categorias, $v['categoria_id']) ?>
                </select>
            </div>
            <?php if (eh_equipe()): ?>
                <div class="col-md-3">
                    <label class="form-label small" for="departamento_id">Departamento</label>
                    <select class="form-select" id="departamento_id" name="departamento_id">
                        <option value="">Todos</option>
                        <?= opcoes_select($departamentos, $v['departamento_id']) ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small" for="tecnico_id">Técnico</label>
                    <select class="form-select" id="tecnico_id" name="tecnico_id">
                        <option value="">Todos</option>
                        <?= opcoes_select($tecnicos, $v['tecnico_id']) ?>
                    </select>
                </div>
            <?php endif; ?>
            <div class="col-md-3">
                <label class="form-label small" for="prazo">Prazo (SLA)</label>
                <select class="form-select" id="prazo" name="prazo">
                    <option value="">Todos</option>
                    <?= opcoes_select(['dentro' => 'Dentro do prazo', 'fora' => 'Fora do prazo'], $v['prazo']) ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small" for="de">Aberto de</label>
                <input type="date" class="form-control" id="de" name="de" value="<?= e($v['de']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small" for="ate">Aberto até</label>
                <input type="date" class="form-control" id="ate" name="ate" value="<?= e($v['ate']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small" for="ordem">Ordenar por</label>
                <select class="form-select" id="ordem" name="ordem">
                    <?= opcoes_select(array_map(fn ($o) => $o[0], $ordens), $ordem) ?>
                </select>
            </div>
            <div class="col d-flex align-items-end justify-content-end gap-2">
                <a href="<?= e(url('chamados/index.php')) ?>" class="btn btn-outline-secondary">Limpar</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Filtrar</button>
            </div>
        </form>
    </div>
</div>

<p class="text-muted small">
    <?= $pag['total'] ?> chamado(s) encontrado(s)<?= $filtrando ? ' · ' . e($f['descricao']) : '' ?>
</p>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>Título</th><th>Solicitante</th><th>Técnico</th><th>Prioridade</th><th>Status</th><th>Aberto em</th><th>Prazo</th><th class="acoes">Ações</th></tr></thead>
            <tbody>
            <?php foreach ($chamados as $c): ?>
                <tr>
                    <td><?= (int) $c['id'] ?></td>
                    <td>
                        <a class="fw-semibold text-decoration-none" href="<?= e(url('chamados/ver.php?id=' . $c['id'])) ?>"><?= e($c['titulo']) ?></a>
                        <div class="small text-muted"><?= e($c['categoria']) ?></div>
                    </td>
                    <td><?= e($c['solicitante']) ?><div class="small text-muted"><?= e($c['sigla']) ?></div></td>
                    <td><?= e($c['tecnico'] ?? '—') ?></td>
                    <td><?= badge_prioridade($c['prioridade']) ?></td>
                    <td><?= badge_status($c['status']) ?></td>
                    <td class="text-nowrap"><?= formatar_data_hora($c['aberto_em']) ?></td>
                    <td class="text-nowrap<?= $c['fora_prazo'] ? ' text-danger fw-semibold' : '' ?>">
                        <?= formatar_data_hora($c['prazo_em']) ?>
                        <?php if ($c['fora_prazo']): ?><div class="small"><i class="bi bi-exclamation-triangle"></i> Fora do prazo</div><?php endif; ?>
                    </td>
                    <td class="acoes">
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('chamados/ver.php?id=' . $c['id'])) ?>" title="Ver" aria-label="Ver"><i class="bi bi-eye"></i></a>
                        <?php if (eh_equipe() || $c['status'] === 'Aberto'): ?>
                            <a class="btn btn-sm btn-outline-primary" href="<?= e(url('chamados/editar.php?id=' . $c['id'])) ?>" title="Editar" aria-label="Editar"><i class="bi bi-pencil"></i></a>
                        <?php endif; ?>
                        <?php if (tem_perfil('admin')): ?>
                            <?= botao_excluir('chamados/excluir.php', (int) $c['id'], "o chamado #{$c['id']} e todo o seu histórico") ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$chamados): ?>
                <tr><td colspan="9" class="text-center text-muted py-4">Nenhum chamado encontrado com esses filtros.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= links_paginacao($pag) ?></div>
<?php require APP_ROOT . '/includes/rodape.php'; ?>
