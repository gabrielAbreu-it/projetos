<?php $voltar = isset($atual) ? 'chamados/ver.php?id=' . $atual['id'] : 'chamados/index.php'; ?>
<div class="card">
    <div class="card-body">
        <form method="post" class="row g-3" novalidate>
            <?= campo_csrf() ?>
            <div class="col-12">
                <label for="titulo" class="form-label">Título *</label>
                <input type="text" class="form-control<?= classe_erro($erros, 'titulo') ?>" id="titulo" name="titulo"
                       value="<?= e($dados['titulo']) ?>" maxlength="120" placeholder="Resuma o problema em uma frase">
                <?= mensagem_erro($erros, 'titulo') ?>
            </div>
            <div class="col-12">
                <label for="descricao" class="form-label">Descrição *</label>
                <textarea class="form-control<?= classe_erro($erros, 'descricao') ?>" id="descricao" name="descricao"
                          rows="5" maxlength="5000"><?= e($dados['descricao']) ?></textarea>
                <?= mensagem_erro($erros, 'descricao') ?>
            </div>
            <div class="col-md-6">
                <label for="categoria_id" class="form-label">Categoria *</label>
                <select class="form-select<?= classe_erro($erros, 'categoria_id') ?>" id="categoria_id" name="categoria_id">
                    <option value="">Selecione</option>
                    <?= opcoes_select(opcoes_categorias($atual ?? null), $dados['categoria_id']) ?>
                </select>
                <?= mensagem_erro($erros, 'categoria_id') ?>
            </div>
            <div class="col-md-6">
                <label for="prioridade" class="form-label">Prioridade *</label>
                <select class="form-select<?= classe_erro($erros, 'prioridade') ?>" id="prioridade" name="prioridade">
                    <?= opcoes_select(lista_para_opcoes(PRIORIDADES), $dados['prioridade']) ?>
                </select>
                <?= mensagem_erro($erros, 'prioridade') ?>
            </div>
            <div class="col-12">
                <label for="equipamento_id" class="form-label">Equipamento relacionado</label>
                <select class="form-select<?= classe_erro($erros, 'equipamento_id') ?>" id="equipamento_id" name="equipamento_id">
                    <option value="">Nenhum</option>
                    <?= opcoes_select(opcoes_equipamentos($atual ?? null), $dados['equipamento_id']) ?>
                </select>
                <?= mensagem_erro($erros, 'equipamento_id') ?>
            </div>
            <?php if (eh_equipe()): ?>
                <div class="col-md-4">
                    <label for="solicitante_id" class="form-label">Solicitante *</label>
                    <select class="form-select<?= classe_erro($erros, 'solicitante_id') ?>" id="solicitante_id" name="solicitante_id">
                        <option value="">Selecione</option>
                        <?= opcoes_select(opcoes_solicitantes($atual ?? null), $dados['solicitante_id']) ?>
                    </select>
                    <?= mensagem_erro($erros, 'solicitante_id') ?>
                </div>
                <div class="col-md-4">
                    <label for="tecnico_id" class="form-label">Técnico responsável</label>
                    <select class="form-select<?= classe_erro($erros, 'tecnico_id') ?>" id="tecnico_id" name="tecnico_id">
                        <option value="">Não atribuído</option>
                        <?= opcoes_select(opcoes_tecnicos($atual ?? null), $dados['tecnico_id']) ?>
                    </select>
                    <?= mensagem_erro($erros, 'tecnico_id') ?>
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Status *</label>
                    <select class="form-select<?= classe_erro($erros, 'status') ?>" id="status" name="status">
                        <?= opcoes_select(lista_para_opcoes(STATUS_CHAMADO), $dados['status']) ?>
                    </select>
                    <?= mensagem_erro($erros, 'status') ?>
                </div>
            <?php endif; ?>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Salvar</button>
                <a href="<?= e(url($voltar)) ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
