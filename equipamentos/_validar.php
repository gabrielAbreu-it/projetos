<?php
/** Converte "1.234,56" ou "1234.56" em número; retorna null se for inválido. */
function ler_valor_monetario(string $texto): ?float
{
    if (str_contains($texto, ',')) {
        $texto = str_replace(['.', ','], ['', '.'], $texto);
    }
    return preg_match('/^\d{1,8}(\.\d{1,2})?$/', $texto) ? (float) $texto : null;
}

/** Lê e valida o formulário de equipamento. Retorna [dados, erros]. */
function validar_equipamento(array $post, ?int $id = null): array
{
    $dados = [
        'patrimonio'      => mb_strtoupper(texto($post, 'patrimonio')),
        'tipo'            => opcao($post, 'tipo', TIPOS_EQUIPAMENTO),
        'marca'           => texto($post, 'marca'),
        'modelo'          => texto($post, 'modelo'),
        'departamento_id' => inteiro($post, 'departamento_id'),
        'data_aquisicao'  => texto($post, 'data_aquisicao'),
        'valor'           => texto($post, 'valor'),
        'status'          => opcao($post, 'status', STATUS_EQUIPAMENTO),
    ];
    $erros = [];

    validar_texto($erros, 'patrimonio', 'Patrimônio', $dados['patrimonio'], 20);
    validar_texto($erros, 'marca', 'Marca', $dados['marca'], 50);
    validar_texto($erros, 'modelo', 'Modelo', $dados['modelo'], 80);

    if (!isset($erros['patrimonio']) && valor_em_uso('equipamentos', 'patrimonio', $dados['patrimonio'], $id)) {
        $erros['patrimonio'] = 'Este número de patrimônio já está cadastrado.';
    }
    if ($dados['tipo'] === '') {
        $erros['tipo'] = 'Selecione o tipo.';
    }
    if ($dados['status'] === '') {
        $erros['status'] = 'Selecione a situação.';
    }
    if (!buscar_valor('SELECT COUNT(*) FROM departamentos WHERE id = ?', [$dados['departamento_id']])) {
        $erros['departamento_id'] = 'Selecione o departamento.';
    }
    if ($dados['data_aquisicao'] !== ''
        && (!data_valida($dados['data_aquisicao']) || $dados['data_aquisicao'] > date('Y-m-d'))) {
        $erros['data_aquisicao'] = 'Informe uma data válida, que não esteja no futuro.';
    }
    if ($dados['valor'] !== '' && ler_valor_monetario($dados['valor']) === null) {
        $erros['valor'] = 'Informe um valor como 1.250,00.';
    }

    return [$dados, $erros];
}

/** Valores na ordem das colunas usadas no INSERT/UPDATE. */
function parametros_equipamento(array $d): array
{
    return [
        $d['departamento_id'], $d['patrimonio'], $d['tipo'], $d['marca'], $d['modelo'],
        $d['data_aquisicao'] ?: null,
        $d['valor'] === '' ? null : ler_valor_monetario($d['valor']),
        $d['status'],
    ];
}
