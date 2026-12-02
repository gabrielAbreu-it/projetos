<?php
/** Lê e valida o formulário de categoria. Retorna [dados, erros]. */
function validar_categoria(array $post, ?int $id = null): array
{
    $dados = [
        'nome'      => texto($post, 'nome'),
        'descricao' => texto($post, 'descricao'),
        'sla_horas' => texto($post, 'sla_horas'),
        'ativo'     => isset($post['ativo']) ? 1 : 0,
    ];
    $erros = [];

    validar_texto($erros, 'nome', 'Nome', $dados['nome'], 60);
    validar_texto($erros, 'descricao', 'Descrição', $dados['descricao'], 200, false);

    $sla = inteiro($post, 'sla_horas');
    if ($sla < 1 || $sla > 720) {
        $erros['sla_horas'] = 'Informe um prazo entre 1 e 720 horas.';
    }
    if (!isset($erros['nome']) && valor_em_uso('categorias', 'nome', $dados['nome'], $id)) {
        $erros['nome'] = 'Já existe uma categoria com este nome.';
    }

    return [$dados, $erros];
}

/** Valores na ordem das colunas usadas no INSERT/UPDATE. */
function parametros_categoria(array $d): array
{
    return [$d['nome'], $d['descricao'] ?: null, (int) $d['sla_horas'], $d['ativo']];
}
