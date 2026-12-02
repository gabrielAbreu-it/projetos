<?php
$departamentos = array_column(
    buscar_todos('SELECT id, nome FROM departamentos WHERE ativo = 1 OR id = ? ORDER BY nome', [(int) $dados['departamento_id']]),
    'nome',
    'id'
);
?>
<div class="card">
    <div class="card-body">
        <form method="post" class="row g-3" novalidate>
            <?= campo_csrf() ?>
            <div class="col-md-4">
                <label for="patrimonio" class="form-label">Patrimônio *</label>
                <input type="text" class="form-control<?= classe_erro($erros, 'patrimonio') ?>" id="patrimonio"
                       name="patrimonio" value="<?= e($dados['patrimonio']) ?>" maxlength="20">
                <?= mensagem_erro($erros, 'patrimonio') ?>
            </div>
            <div class="col-md-4">
                <label for="tipo" class="form-label">Tipo *</label>
                <select class="form-select<?= classe_erro($erros, 'tipo') ?>" id="tipo" name="tipo">
                    <option value="">Selecione</option>
                    <?= opcoes_select(lista_para_opcoes(TIPOS_EQUIPAMENTO), $dados['tipo']) ?>
                </select>
                <?= mensagem_erro($erros, 'tipo') ?>
            </div>
            <div class="col-md-4">
                <label for="status" class="form-label">Situação *</label>
                <select class="form-select<?= classe_erro($erros, 'status') ?>" id="status" name="status">
                    <?= opcoes_select(lista_para_opcoes(STATUS_EQUIPAMENTO), $dados['status']) ?>
                </select>
                <?= mensagem_erro($erros, 'status') ?>
            </div>
            <div class="col-md-4">
                <label for="marca" class="form-label">Marca *</label>
                <input type="text" class="form-control<?= classe_erro($erros, 'marca') ?>" id="marca" name="marca"
                       value="<?= e($dados['marca']) ?>" maxlength="50">
                <?= mensagem_erro($erros, 'marca') ?>
            </div>
            <div class="col-md-8">
                <label for="modelo" class="form-label">Modelo *</label>
                <input type="text" class="form-control<?= classe_erro($erros, 'modelo') ?>" id="modelo" name="modelo"
                       value="<?= e($dados['modelo']) ?>" maxlength="80">
                <?= mensagem_erro($erros, 'modelo') ?>
            </div>
            <div class="col-md-4">
                <label for="departamento_id" class="form-label">Departamento *</label>
                <select class="form-select<?= classe_erro($erros, 'departamento_id') ?>" id="departamento_id" name="departamento_id">
                    <option value="">Selecione</option>
                    <?= opcoes_select($departamentos, $dados['departamento_id']) ?>
                </select>
                <?= mensagem_erro($erros, 'departamento_id') ?>
            </div>
            <div class="col-md-4">
                <label for="data_aquisicao" class="form-label">Data de aquisição</label>
                <input type="date" class="form-control<?= classe_erro($erros, 'data_aquisicao') ?>" id="data_aquisicao"
                       name="data_aquisicao" value="<?= e($dados['data_aquisicao']) ?>" max="<?= date('Y-m-d') ?>">
                <?= mensagem_erro($erros, 'data_aquisicao') ?>
            </div>
            <div class="col-md-4">
                <label for="valor" class="form-label">Valor (R$)</label>
                <input type="text" inputmode="decimal" class="form-control<?= classe_erro($erros, 'valor') ?>" id="valor"
                       name="valor" value="<?= e($dados['valor']) ?>" placeholder="0,00">
                <?= mensagem_erro($erros, 'valor') ?>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Salvar</button>
                <a href="<?= e(url('equipamentos/index.php')) ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
