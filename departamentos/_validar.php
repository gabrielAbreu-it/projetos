<?php
/** Lê e valida o formulário de departamento. Retorna [dados, erros]. */
function validar_departamento(array $post, ?int $id = null): array
{
    $dados = [
        'nome'        => texto($post, 'nome'),
        'sigla'       => mb_strtoupper(texto($post, 'sigla')),
        'localizacao' => texto($post, 'localizacao'),
        'ramal'       => texto($post, 'ramal'),
        'ativo'       => isset($post['ativo']) ? 1 : 0,
    ];
    $erros = [];

    validar_texto($erros, 'nome', 'Nome', $dados['nome'], 80);
    validar_texto($erros, 'sigla', 'Sigla', $dados['sigla'], 10);
    validar_texto($erros, 'localizacao', 'Localização', $dados['localizacao'], 100, false);

    if ($dados['ramal'] !== '' && !preg_match('/^\d{1,10}$/', $dados['ramal'])) {
        $erros['ramal'] = 'O ramal deve conter apenas números (até 10).';
    }
    if (!isset($erros['nome']) && valor_em_uso('departamentos', 'nome', $dados['nome'], $id)) {
        $erros['nome'] = 'Já existe um departamento com este nome.';
    }
    if (!isset($erros['sigla']) && valor_em_uso('departamentos', 'sigla', $dados['sigla'], $id)) {
        $erros['sigla'] = 'Já existe um departamento com esta sigla.';
    }

    return [$dados, $erros];
}

/** Valores na ordem das colunas usadas no INSERT/UPDATE. */
function parametros_departamento(array $d): array
{
    return [$d['nome'], $d['sigla'], $d['localizacao'] ?: null, $d['ramal'] ?: null, $d['ativo']];
}
