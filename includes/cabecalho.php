<?php
/**
 * Topo das páginas internas.
 * A página define $titulo e $menu antes de incluir este arquivo.
 */
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; frame-ancestors 'none'; form-action 'self'");

$menu = $menu ?? '';
$itens = [
    'dashboard'    => ['Início', 'dashboard.php', 'bi-house', true],
    'chamados'     => ['Chamados', 'chamados/index.php', 'bi-ticket-detailed', true],
    'equipamentos' => ['Equipamentos', 'equipamentos/index.php', 'bi-pc-display', eh_equipe()],
    'relatorios'   => ['Relatórios', 'relatorios/index.php', 'bi-bar-chart', eh_equipe()],
];
$cadastros = [
    'usuarios'      => ['Usuários', 'usuarios/index.php', 'bi-people'],
    'departamentos' => ['Departamentos', 'departamentos/index.php', 'bi-building'],
    'categorias'    => ['Categorias', 'categorias/index.php', 'bi-tags'],
];
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo ?? 'Help Desk') ?> · Help Desk TI</title>
    <link rel="stylesheet" href="<?= e(url('assets/vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>">
</head>
<body class="bg-body-tertiary">
<nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= e(url('dashboard.php')) ?>">
            <i class="bi bi-headset"></i> Help Desk TI
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Abrir menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <?php foreach ($itens as $chave => [$rotulo, $destino, $icone, $visivel]): ?>
                    <?php if ($visivel): ?>
                        <li class="nav-item">
                            <a class="nav-link<?= $menu === $chave ? ' active' : '' ?>" href="<?= e(url($destino)) ?>">
                                <i class="bi <?= $icone ?>"></i> <?= e($rotulo) ?>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
                <?php if (tem_perfil('admin')): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle<?= isset($cadastros[$menu]) ? ' active' : '' ?>" href="#"
                           role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-gear"></i> Cadastros
                        </a>
                        <ul class="dropdown-menu" data-bs-theme="light">
                            <?php foreach ($cadastros as [$rotulo, $destino, $icone]): ?>
                                <li><a class="dropdown-item" href="<?= e(url($destino)) ?>"><i class="bi <?= $icone ?>"></i> <?= e($rotulo) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i> <?= e(usuario()['nome']) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" data-bs-theme="light">
                        <li><span class="dropdown-item-text small text-muted"><?= e(PERFIS[usuario()['perfil']]) ?></span></li>
                        <li><a class="dropdown-item" href="<?= e(url('perfil/senha.php')) ?>"><i class="bi bi-key"></i> Alterar senha</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="post" action="<?= e(url('logout.php')) ?>">
                                <?= campo_csrf() ?>
                                <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right"></i> Sair</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php foreach (consumir_flash() as $f): ?>
        <div class="alert alert-<?= e($f['tipo']) ?> alert-dismissible fade show" role="alert">
            <?= e($f['mensagem']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    <?php endforeach; ?>
