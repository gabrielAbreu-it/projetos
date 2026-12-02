<?php
require dirname(__DIR__) . '/includes/init.php';
exigir_perfil('admin');

$q = texto($_GET, 'q');
$where = '';
$parametros = [];
if ($q !== '') {
    $where = 'WHERE d.nome LIKE ? OR d.sigla LIKE ?';
    $parametros = [termo_like($q), termo_like($q)];
}

$pag = paginar((int) buscar_valor("SELECT COUNT(*) FROM departamentos d {$where}", $parametros));
$departamentos = buscar_todos(
    "SELECT d.*,
            (SELECT COUNT(*) FROM usuarios u WHERE u.departamento_id = d.id) AS total_usuarios,
            (SELECT COUNT(*) FROM equipamentos q WHERE q.departamento_id = d.id) AS total_equipamentos
       FROM departamentos d {$where}
      ORDER BY d.nome
      LIMIT {$pag['limite']} OFFSET {$pag['inicio']}",
    $parametros
);

$titulo = 'Departamentos';
$menu = 'departamentos';
require APP_ROOT . '/includes/cabecalho.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Departamentos</h1>
    <a href="<?= e(url('departamentos/criar.php')) ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo departamento</a>
</div>

<form class="row g-2 mb-3" method="get">
    <div class="col-sm-6 col-md-4">
        <input type="search" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Buscar por nome ou sigla" aria-label="Buscar">
    </div>
    <div class="col-auto"><button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> Buscar</button></div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Sigla</th><th>Nome</th><th>Localização</th><th>Ramal</th><th>Usuários</th><th>Equipamentos</th><th>Situação</th><th class="acoes">Ações</th></tr></thead>
            <tbody>
            <?php foreach ($departamentos as $d): ?>
                <tr>
                    <td class="fw-semibold"><?= e($d['sigla']) ?></td>
                    <td><?= e($d['nome']) ?></td>
                    <td><?= e($d['localizacao'] ?? '—') ?></td>
                    <td><?= e($d['ramal'] ?? '—') ?></td>
                    <td><?= (int) $d['total_usuarios'] ?></td>
                    <td><?= (int) $d['total_equipamentos'] ?></td>
                    <td><?= badge_ativo($d['ativo']) ?></td>
                    <td class="acoes">
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('departamentos/editar.php?id=' . $d['id'])) ?>" title="Editar" aria-label="Editar"><i class="bi bi-pencil"></i></a>
                        <?= botao_excluir('departamentos/excluir.php', (int) $d['id'], "o departamento {$d['nome']}") ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$departamentos): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">Nenhum departamento encontrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= links_paginacao($pag) ?></div>
<?php require APP_ROOT . '/includes/rodape.php'; ?>
