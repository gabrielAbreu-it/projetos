<?php
/**
 * Filtros da busca de equipamentos (usados na tela e no PDF).
 * Retorna ['valores', 'where', 'parametros', 'descricao'].
 */
function filtros_equipamentos(array $get): array
{
    $valores = [
        'q'               => texto($get, 'q'),
        'tipo'            => opcao($get, 'tipo', TIPOS_EQUIPAMENTO),
        'status'          => opcao($get, 'status', STATUS_EQUIPAMENTO),
        'departamento_id' => inteiro($get, 'departamento_id'),
        'adquirido_de'    => data_valida(texto($get, 'adquirido_de')) ? texto($get, 'adquirido_de') : '',
        'adquirido_ate'   => data_valida(texto($get, 'adquirido_ate')) ? texto($get, 'adquirido_ate') : '',
    ];
    $condicoes = [];
    $parametros = [];
    $descricao = [];

    if ($valores['q'] !== '') {
        $condicoes[] = '(e.patrimonio LIKE ? OR e.marca LIKE ? OR e.modelo LIKE ?)';
        $t = termo_like($valores['q']);
        array_push($parametros, $t, $t, $t);
        $descricao[] = "Texto: {$valores['q']}";
    }
    foreach (['tipo' => 'Tipo', 'status' => 'Situação'] as $campo => $rotulo) {
        if ($valores[$campo] !== '') {
            $condicoes[] = "e.{$campo} = ?";
            $parametros[] = $valores[$campo];
            $descricao[] = "{$rotulo}: {$valores[$campo]}";
        }
    }
    if ($valores['departamento_id']) {
        $condicoes[] = 'e.departamento_id = ?';
        $parametros[] = $valores['departamento_id'];
        $descricao[] = 'Departamento: ' . buscar_valor('SELECT nome FROM departamentos WHERE id = ?', [$valores['departamento_id']]);
    }
    if ($valores['adquirido_de'] !== '') {
        $condicoes[] = 'e.data_aquisicao >= ?';
        $parametros[] = $valores['adquirido_de'];
        $descricao[] = 'Adquirido a partir de ' . formatar_data($valores['adquirido_de']);
    }
    if ($valores['adquirido_ate'] !== '') {
        $condicoes[] = 'e.data_aquisicao <= ?';
        $parametros[] = $valores['adquirido_ate'];
        $descricao[] = 'Adquirido até ' . formatar_data($valores['adquirido_ate']);
    }

    return [
        'valores'    => $valores,
        'where'      => $condicoes ? 'WHERE ' . implode(' AND ', $condicoes) : '',
        'parametros' => $parametros,
        'descricao'  => $descricao ? implode(' | ', $descricao) : 'Sem filtros (todos os registros)',
    ];
}
