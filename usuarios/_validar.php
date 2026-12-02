<?php
/**
 * Lê e valida o formulário de usuário. Retorna [dados, erros].
 * $id nulo significa cadastro novo (senha obrigatória).
 */
function validar_usuario(array $post, ?int $id = null): array
{
    $dados = [
        'nome'            => texto($post, 'nome'),
        'email'           => mb_strtolower(texto($post, 'email')),
        'departamento_id' => inteiro($post, 'departamento_id'),
        'perfil'          => opcao($post, 'perfil', array_keys(PERFIS)),
        'ativo'           => isset($post['ativo']) ? 1 : 0,
        'senha'           => is_string($post['senha'] ?? null) ? $post['senha'] : '',
    ];
    $erros = [];

    validar_texto($erros, 'nome', 'Nome', $dados['nome'], 100);
    validar_texto($erros, 'email', 'E-mail', $dados['email'], 120);

    if (!isset($erros['email'])) {
        if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            $erros['email'] = 'Informe um e-mail válido.';
        } elseif (valor_em_uso('usuarios', 'email', $dados['email'], $id)) {
            $erros['email'] = 'Este e-mail já está cadastrado.';
        }
    }
    if (!buscar_valor('SELECT COUNT(*) FROM departamentos WHERE id = ?', [$dados['departamento_id']])) {
        $erros['departamento_id'] = 'Selecione o departamento.';
    }
    if ($dados['perfil'] === '') {
        $erros['perfil'] = 'Selecione o perfil.';
    }

    if ($id === null || $dados['senha'] !== '') {
        if ($msg = erro_senha($dados['senha'])) {
            $erros['senha'] = $msg;
        }
    }

    // O administrador não pode retirar o próprio acesso.
    if ($id !== null && $id === usuario()['id']) {
        if ($dados['perfil'] !== 'admin') {
            $erros['perfil'] = 'Você não pode remover o seu próprio perfil de administrador.';
        }
        if (!$dados['ativo']) {
            $erros['ativo'] = 'Você não pode desativar o seu próprio usuário.';
        }
    }

    return [$dados, $erros];
}
