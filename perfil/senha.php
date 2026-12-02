<?php
require dirname(__DIR__) . '/includes/init.php';
exigir_login();

$erros = [];

if (eh_post()) {
    $atual = is_string($_POST['senha_atual'] ?? null) ? $_POST['senha_atual'] : '';
    $nova = is_string($_POST['nova_senha'] ?? null) ? $_POST['nova_senha'] : '';
    $confirmacao = is_string($_POST['confirmacao'] ?? null) ? $_POST['confirmacao'] : '';

    $hash = (string) buscar_valor('SELECT senha_hash FROM usuarios WHERE id = ?', [usuario()['id']]);

    if (!password_verify($atual, $hash)) {
        $erros['senha_atual'] = 'Senha atual incorreta.';
    }
    if ($msg = erro_senha($nova)) {
        $erros['nova_senha'] = $msg;
    }
    if ($nova !== $confirmacao) {
        $erros['confirmacao'] = 'A confirmação não confere com a nova senha.';
    }

    if (!$erros) {
        $novoHash = password_hash($nova, PASSWORD_DEFAULT);
        consultar('UPDATE usuarios SET senha_hash = ? WHERE id = ?', [$novoHash, usuario()['id']]);
        session_regenerate_id(true);
        $_SESSION['impressao'] = impressao_senha($novoHash);
        flash('success', 'Senha alterada com sucesso.');
        redirecionar('dashboard.php');
    }
}

$titulo = 'Alterar senha';
require APP_ROOT . '/includes/cabecalho.php';
?>
<h1 class="h3 mb-3">Alterar senha</h1>
<div class="card">
    <div class="card-body">
        <form method="post" class="row g-3">
            <?= campo_csrf() ?>
            <?php foreach ([
                'senha_atual' => ['Senha atual', 'current-password'],
                'nova_senha'  => ['Nova senha', 'new-password'],
                'confirmacao' => ['Confirme a nova senha', 'new-password'],
            ] as $campo => [$rotulo, $autocomplete]): ?>
                <div class="col-md-4">
                    <label for="<?= $campo ?>" class="form-label"><?= e($rotulo) ?></label>
                    <input type="password" class="form-control<?= classe_erro($erros, $campo) ?>" id="<?= $campo ?>"
                           name="<?= $campo ?>" autocomplete="<?= $autocomplete ?>" required>
                    <?= mensagem_erro($erros, $campo) ?>
                </div>
            <?php endforeach; ?>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a href="<?= e(url('dashboard.php')) ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require APP_ROOT . '/includes/rodape.php'; ?>
