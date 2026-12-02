<?php
require dirname(__DIR__) . '/includes/init.php';
require __DIR__ . '/_validar.php';
exigir_perfil('admin');

$id = inteiro($_GET, 'id');
$dados = buscar_um('SELECT id, nome, email, departamento_id, perfil, ativo FROM usuarios WHERE id = ?', [$id]) ?? nao_encontrado();
$erros = [];

if (eh_post()) {
    [$dados, $erros] = validar_usuario($_POST, $id);
    if (!$erros) {
        // Salvar o cadastro também desfaz um eventual bloqueio por tentativas de login.
        consultar(
            'UPDATE usuarios SET departamento_id = ?, nome = ?, email = ?, perfil = ?, ativo = ?,
                    tentativas_login = 0, bloqueado_ate = NULL
              WHERE id = ?',
            [$dados['departamento_id'], $dados['nome'], $dados['email'], $dados['perfil'], $dados['ativo'], $id]
        );

        if ($dados['senha'] !== '') {
            $hash = password_hash($dados['senha'], PASSWORD_DEFAULT);
            consultar('UPDATE usuarios SET senha_hash = ? WHERE id = ?', [$hash, $id]);
            if ($id === usuario()['id']) {
                $_SESSION['impressao'] = impressao_senha($hash);
            }
        }

        flash('success', 'Usuário atualizado.');
        redirecionar('usuarios/index.php');
    }
}

$titulo = 'Editar usuário';
$menu = 'usuarios';
require APP_ROOT . '/includes/cabecalho.php';
echo '<h1 class="h3 mb-3">Editar usuário</h1>';
require __DIR__ . '/_form.php';
require APP_ROOT . '/includes/rodape.php';
