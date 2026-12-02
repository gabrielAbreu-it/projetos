<?php
$departamentos = array_column(
    buscar_todos('SELECT id, nome FROM departamentos WHERE ativo = 1 OR id = ? ORDER BY nome', [(int) $dados['departamento_id']]),
    'nome',
    'id'
);
$edicao = isset($id);
?>
<div class="card">
    <div class="card-body">
        <form method="post" class="row g-3" novalidate>
            <?= campo_csrf() ?>
            <div class="col-md-6">
                <label for="nome" class="form-label">Nome completo *</label>
                <input type="text" class="form-control<?= classe_erro($erros, 'nome') ?>" id="nome" name="nome"
                       value="<?= e($dados['nome']) ?>" maxlength="100">
                <?= mensagem_erro($erros, 'nome') ?>
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">E-mail *</label>
                <input type="email" class="form-control<?= classe_erro($erros, 'email') ?>" id="email" name="email"
                       value="<?= e($dados['email']) ?>" maxlength="120" autocomplete="off">
                <?= mensagem_erro($erros, 'email') ?>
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
                <label for="perfil" class="form-label">Perfil *</label>
                <select class="form-select<?= classe_erro($erros, 'perfil') ?>" id="perfil" name="perfil">
                    <?= opcoes_select(PERFIS, $dados['perfil']) ?>
                </select>
                <?= mensagem_erro($erros, 'perfil') ?>
            </div>
            <div class="col-md-4">
                <label for="senha" class="form-label"><?= $edicao ? 'Nova senha' : 'Senha *' ?></label>
                <input type="password" class="form-control<?= classe_erro($erros, 'senha') ?>" id="senha" name="senha"
                       autocomplete="new-password">
                <?= mensagem_erro($erros, 'senha') ?>
                <div class="form-text">
                    <?= $edicao ? 'Deixe em branco para manter a atual.' : 'Mínimo de 8 caracteres, com letras e números.' ?>
                </div>
            </div>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input class="form-check-input<?= classe_erro($erros, 'ativo') ?>" type="checkbox" id="ativo" name="ativo"
                           value="1"<?= $dados['ativo'] ? ' checked' : '' ?>>
                    <label class="form-check-label" for="ativo">Usuário ativo (pode acessar o sistema)</label>
                    <?= mensagem_erro($erros, 'ativo') ?>
                </div>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Salvar</button>
                <a href="<?= e(url('usuarios/index.php')) ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
