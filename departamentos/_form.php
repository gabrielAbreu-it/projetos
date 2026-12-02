<div class="card">
    <div class="card-body">
        <form method="post" class="row g-3" novalidate>
            <?= campo_csrf() ?>
            <div class="col-md-8">
                <label for="nome" class="form-label">Nome *</label>
                <input type="text" class="form-control<?= classe_erro($erros, 'nome') ?>" id="nome" name="nome"
                       value="<?= e($dados['nome']) ?>" maxlength="80">
                <?= mensagem_erro($erros, 'nome') ?>
            </div>
            <div class="col-md-4">
                <label for="sigla" class="form-label">Sigla *</label>
                <input type="text" class="form-control<?= classe_erro($erros, 'sigla') ?>" id="sigla" name="sigla"
                       value="<?= e($dados['sigla']) ?>" maxlength="10">
                <?= mensagem_erro($erros, 'sigla') ?>
            </div>
            <div class="col-md-8">
                <label for="localizacao" class="form-label">Localização</label>
                <input type="text" class="form-control<?= classe_erro($erros, 'localizacao') ?>" id="localizacao"
                       name="localizacao" value="<?= e($dados['localizacao']) ?>" maxlength="100">
                <?= mensagem_erro($erros, 'localizacao') ?>
            </div>
            <div class="col-md-4">
                <label for="ramal" class="form-label">Ramal</label>
                <input type="text" inputmode="numeric" class="form-control<?= classe_erro($erros, 'ramal') ?>"
                       id="ramal" name="ramal" value="<?= e($dados['ramal']) ?>" maxlength="10">
                <?= mensagem_erro($erros, 'ramal') ?>
            </div>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="ativo" name="ativo" value="1"<?= $dados['ativo'] ? ' checked' : '' ?>>
                    <label class="form-check-label" for="ativo">Departamento ativo</label>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Salvar</button>
                <a href="<?= e(url('departamentos/index.php')) ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
