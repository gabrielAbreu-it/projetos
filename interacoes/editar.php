<?php
require dirname(__DIR__) . '/includes/init.php';
require APP_ROOT . '/chamados/_funcoes.php';
require __DIR__ . '/_validar.php';
exigir_login();

$id = inteiro($_GET, 'id');
$interacao = buscar_um('SELECT * FROM interacoes WHERE id = ?', [$id]) ?? nao_encontrado();
$chamado = carregar_chamado((int) $interacao['chamado_id']);

if (!pode_alterar_interacao($interacao, $chamado)) {
    pagina_erro(403, 'Acesso negado', 'Você não pode alterar este comentário.');
}

$dados = $interacao;
$erros = [];

if (eh_post()) {
    [$dados, $erros] = validar_interacao($_POST);
    if (!$erros) {
        consultar(
            'UPDATE interacoes SET mensagem = ?, interna = ?, tempo_gasto_min = ?, atualizado_em = NOW() WHERE id = ?',
            [
                $dados['mensagem'],
                $dados['interna'],
                eh_equipe() ? (int) $dados['tempo_gasto_min'] : (int) $interacao['tempo_gasto_min'],
                $id,
            ]
        );
        flash('success', 'Comentário atualizado.');
        redirecionar('chamados/ver.php?id=' . $chamado['id']);
    }
}

$titulo = 'Editar comentário';
$menu = 'chamados';
require APP_ROOT . '/includes/cabecalho.php';
?>
<h1 class="h3 mb-3">Editar comentário · chamado #<?= (int) $chamado['id'] ?></h1>
<div class="card">
    <div class="card-body">
        <form method="post" class="row g-3" novalidate>
            <?= campo_csrf() ?>
            <div class="col-12">
                <label for="mensagem" class="form-label">Comentário *</label>
                <textarea class="form-control<?= classe_erro($erros, 'mensagem') ?>" id="mensagem" name="mensagem" rows="5" maxlength="5000"><?= e($dados['mensagem']) ?></textarea>
                <?= mensagem_erro($erros, 'mensagem') ?>
            </div>
            <?php if (eh_equipe()): ?>
                <div class="col-sm-4">
                    <label for="tempo_gasto_min" class="form-label">Tempo gasto (minutos)</label>
                    <input type="number" class="form-control<?= classe_erro($erros, 'tempo_gasto_min') ?>" id="tempo_gasto_min" name="tempo_gasto_min" min="0" max="1440" value="<?= e($dados['tempo_gasto_min']) ?>">
                    <?= mensagem_erro($erros, 'tempo_gasto_min') ?>
                </div>
                <div class="col-sm-8 d-flex align-items-end">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="interna" name="interna" value="1"<?= $dados['interna'] ? ' checked' : '' ?>>
                        <label class="form-check-label" for="interna">Nota interna</label>
                    </div>
                </div>
            <?php endif; ?>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Salvar</button>
                <a href="<?= e(url('chamados/ver.php?id=' . $chamado['id'])) ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require APP_ROOT . '/includes/rodape.php'; ?>
