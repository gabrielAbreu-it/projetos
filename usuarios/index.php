<?php
require dirname(__DIR__) . '/includes/init.php';
exigir_perfil('admin');

$q = texto($_GET, 'q');
$perfil = opcao($_GET, 'perfil', array_keys(PERFIS));
$departamento = inteiro($_GET, 'departamento_id');

$condicoes = [];
$parametros = [];
if ($q !== '') {
    $condicoes[] = '(u.nome LIKE ? OR u.email LIKE ?)';
    array_push($parametros, termo_like($q), termo_like($q));
}
if ($perfil !== '') {
    $condicoes[] = 'u.perfil = ?';
    $parametros[] = $perfil;
}
if ($departamento) {
    $condicoes[] = 'u.departamento_id = ?';
    $parametros[] = $departamento;
}
$where = $condicoes ? 'WHERE ' . implode(' AND ', $condicoes) : '';

$pag = paginar((int) buscar_valor("SELECT COUNT(*) FROM usuarios u {$where}", $parametros));
$usuarios = buscar_todos(
    "SELECT u.id, u.nome, u.email, u.perfil, u.ativo, u.ultimo_acesso, d.sigla
       FROM usuarios u
       JOIN departamentos d ON d.id = u.departamento_id
       {$where}
      ORDER BY u.nome
      LIMIT {$pag['limite']} OFFSET {$pag['inicio']}",
    $parametros
);
$departamentos = array_column(buscar_todos('SELECT id, nome FROM departamentos ORDER BY nome'), 'nome', 'id');

$titulo = 'Usuários';
$menu = 'usuarios';
require APP_ROOT . '/includes/cabecalho.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Usuários</h1>
    <a href="<?= e(url('usuarios/criar.php')) ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Novo usuário</a>
</div>

<form class="row g-2 mb-3" method="get">
    <div class="col-md-4">
        <input type="search" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Buscar por nome ou e-mail" aria-label="Buscar">
    </div>
    <div class="col-md-3">
        <select class="form-select" name="perfil" aria-label="Perfil">
            <option value="">Todos os perfis</option>
            <?= opcoes_select(PERFIS, $perfil) ?>
        </select>
    </div>
    <div class="col-md-3">
        <select class="form-select" name="departamento_id" aria-label="Departamento">
            <option value="">Todos os departamentos</option>
            <?= opcoes_select($departamentos, $departamento) ?>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-primary w-100" type="submit"><i class="bi bi-search"></i> Buscar</button></div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Depto.</th><th>Último acesso</th><th>Situação</th><th class="acoes">Ações</th></tr></thead>
            <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td class="fw-semibold"><?= e($u['nome']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e(PERFIS[$u['perfil']]) ?></td>
                    <td><?= e($u['sigla']) ?></td>
                    <td><?= formatar_data_hora($u['ultimo_acesso']) ?></td>
                    <td><?= badge_ativo($u['ativo']) ?></td>
                    <td class="acoes">
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('usuarios/editar.php?id=' . $u['id'])) ?>" title="Editar" aria-label="Editar"><i class="bi bi-pencil"></i></a>
                        <?php if ((int) $u['id'] !== usuario()['id']): ?>
                            <?= botao_excluir('usuarios/excluir.php', (int) $u['id'], "o usuário {$u['nome']}") ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$usuarios): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Nenhum usuário encontrado.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= links_paginacao($pag) ?></div>
<?php require APP_ROOT . '/includes/rodape.php'; ?>
