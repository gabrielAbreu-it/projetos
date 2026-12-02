<?php
require dirname(__DIR__) . '/includes/init.php';
exigir_perfil('admin');

$q = texto($_GET, 'q');
$where = '';
$parametros = [];
if ($q !== '') {
    $where = 'WHERE c.nome LIKE ? OR c.descricao LIKE ?';
    $parametros = [termo_like($q), termo_like($q)];
}

$pag = paginar((int) buscar_valor("SELECT COUNT(*) FROM categorias c {$where}", $parametros));
$categorias = buscar_todos(
    "SELECT c.*, (SELECT COUNT(*) FROM chamados ch WHERE ch.categoria_id = c.id) AS total_chamados
       FROM categorias c {$where}
      ORDER BY c.nome
      LIMIT {$pag['limite']} OFFSET {$pag['inicio']}",
    $parametros
);

$titulo = 'Categorias';
$menu = 'categorias';
require APP_ROOT . '/includes/cabecalho.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Categorias</h1>
    <a href="<?= e(url('categorias/criar.php')) ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nova categoria</a>
</div>

<form class="row g-2 mb-3" method="get">
    <div class="col-sm-6 col-md-4">
        <input type="search" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Buscar por nome ou descrição" aria-label="Buscar">
    </div>
    <div class="col-auto"><button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> Buscar</button></div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nome</th><th>Descrição</th><th>SLA</th><th>Chamados</th><th>Situação</th><th class="acoes">Ações</th></tr></thead>
            <tbody>
            <?php foreach ($categorias as $c): ?>
                <tr>
                    <td class="fw-semibold"><?= e($c['nome']) ?></td>
                    <td><?= e($c['descricao'] ?? '—') ?></td>
                    <td><?= (int) $c['sla_horas'] ?> h</td>
                    <td><?= (int) $c['total_chamados'] ?></td>
                    <td><?= badge_ativo($c['ativo']) ?></td>
                    <td class="acoes">
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('categorias/editar.php?id=' . $c['id'])) ?>" title="Editar" aria-label="Editar"><i class="bi bi-pencil"></i></a>
                        <?= botao_excluir('categorias/excluir.php', (int) $c['id'], "a categoria {$c['nome']}") ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$categorias): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Nenhuma categoria encontrada.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= links_paginacao($pag) ?></div>
<?php require APP_ROOT . '/includes/rodape.php'; ?>
