<?php
require __DIR__ . '/includes/init.php';

if (usuario()) {
    redirecionar('dashboard.php');
}

$email = '';
$erro = '';

if (eh_post()) {
    $email = texto($_POST, 'email');
    $senha = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';

    if ($email === '' || $senha === '') {
        $erro = 'Informe o e-mail e a senha.';
    } elseif (entrar($email, $senha)) {
        redirecionar('dashboard.php');
    } else {
        // Mensagem genérica: não revela se o e-mail existe.
        $erro = sprintf(
            'E-mail ou senha inválidos. Após %d tentativas erradas o acesso é bloqueado por %d minutos.',
            config('max_tentativas'),
            config('minutos_bloqueio')
        );
    }
}

header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; frame-ancestors 'none'; form-action 'self'");
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar · Help Desk TI</title>
    <link rel="stylesheet" href="<?= e(url('assets/vendor/bootstrap/css/bootstrap.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/app.css')) ?>">
</head>
<body class="bg-body-tertiary d-flex align-items-center min-vh-100">
<main class="container login-caixa">
    <div class="text-center mb-4">
        <i class="bi bi-headset display-4 text-primary"></i>
        <h1 class="h3 mt-2">Help Desk TI</h1>
        <p class="text-muted">Gestão de chamados e equipamentos</p>
    </div>

    <?php foreach (consumir_flash() as $f): ?>
        <div class="alert alert-<?= e($f['tipo']) ?>" role="alert"><?= e($f['mensagem']) ?></div>
    <?php endforeach; ?>
    <?php if ($erro): ?>
        <div class="alert alert-danger" role="alert"><?= e($erro) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body p-4">
            <form method="post">
                <?= campo_csrf() ?>
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>"
                           autocomplete="username" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" class="form-control" id="senha" name="senha"
                           autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Entrar</button>
            </form>
        </div>
    </div>
</main>
</body>
</html>
