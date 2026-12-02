<div class="card">
    <div class="card-body">
        <form method="post" class="row g-3" novalidate>
            <?= campo_csrf() ?>
            <div class="col-md-8">
                <label for="nome" class="form-label">Nome *</label>
                <input type="text" class="form-control<?= classe_erro($erros, 'nome') ?>" id="nome" name="nome"
                       value="<?= e($dados['nome']) ?>" maxlength="60">
                <?= mensagem_erro($erros, 'nome') ?>
            </div>
            <div class="col-md-4">
                <label for="sla_horas" class="form-label">SLA (horas) *</label>
                <input type="number" class="form-control<?= classe_erro($erros, 'sla_horas') ?>" id="sla_horas"
                       name="sla_horas" value="<?= e($dados['sla_horas']) ?>" min="1" max="720">
                <?= mensagem_erro($erros, 'sla_horas') ?>
                <div class="form-text">Prazo em horas corridas. Vale para novos chamados.</div>
            </div>
            <div class="col-12">
                <label for="descricao" class="form-label">Descrição</label>
                <input type="text" class="form-control<?= classe_erro($erros, 'descricao') ?>" id="descricao"
                       name="descricao" value="<?= e($dados['descricao']) ?>" maxlength="200">
                <?= mensagem_erro($erros, 'descricao') ?>
            </div>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="ativo" name="ativo" value="1"<?= $dados['ativo'] ? ' checked' : '' ?>>
                    <label class="form-check-label" for="ativo">Categoria ativa</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Salvar</button>
                <a href="<?= e(url('categorias/index.php')) ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
