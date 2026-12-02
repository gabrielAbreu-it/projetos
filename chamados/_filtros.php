<?php
/**
 * Busca avançada de chamados (usada na tela e no PDF).
 * Combina filtros de texto, listas, relacionamentos, período e situação do prazo.
 * Retorna ['valores', 'where', 'parametros', 'descricao'].
 */
require_once __DIR__ . '/_funcoes.php';

function filtros_chamados(array $get): array
{
    $valores = [
        'q'               => texto($get, 'q'),
        'status'          => opcao($get, 'status', [...STATUS_CHAMADO, 'pendentes', 'atendimento']),
        'prioridade'      => opcao($get, 'prioridade', PRIORIDADES),
        'categoria_id'    => inteiro($get, 'categoria_id'),
        'departamento_id' => eh_equipe() ? inteiro($get, 'departamento_id') : 0,
        'tecnico_id'      => eh_equipe() ? inteiro($get, 'tecnico_id') : 0,
        'de'              => data_valida(texto($get, 'de')) ? texto($get, 'de') : '',
        'ate'             => data_valida(texto($get, 'ate')) ? texto($get, 'ate') : '',
        'prazo'           => opcao($get, 'prazo', ['dentro', 'fora']),
    ];
    $condicoes = [];
    $parametros = [];
    $descricao = [];

    // O solicitante nunca enxerga chamados de outras pessoas.
    if (!eh_equipe()) {
        $condicoes[] = 'c.solicitante_id = ?';
        $parametros[] = usuario()['id'];
    }

    // 1) Texto livre: título, descrição, solicitante ou número do chamado
    if ($valores['q'] !== '') {
        $termo = termo_like($valores['q']);
        $numero = ltrim($valores['q'], '#');
        $condicoes[] = '(c.titulo LIKE ? OR c.descricao LIKE ? OR s.nome LIKE ? OR c.id = ?)';
        array_push($parametros, $termo, $termo, $termo, ctype_digit($numero) ? (int) $numero : 0);
        $descricao[] = "Texto: {$valores['q']}";
    }

    // 2) Listas fixas
    if ($valores['status'] === 'pendentes') {
        $condicoes[] = "c.status NOT IN ('Resolvido', 'Cancelado')";
        $descricao[] = 'Status: Pendentes';
    } elseif ($valores['status'] === 'atendimento') {
        $condicoes[] = "c.status IN ('Em andamento', 'Aguardando')";
        $descricao[] = 'Status: Em atendimento';
    } elseif ($valores['status'] !== '') {
        $condicoes[] = 'c.status = ?';
        $parametros[] = $valores['status'];
        $descricao[] = "Status: {$valores['status']}";
    }
    if ($valores['prioridade'] !== '') {
        $condicoes[] = 'c.prioridade = ?';
        $parametros[] = $valores['prioridade'];
        $descricao[] = "Prioridade: {$valores['prioridade']}";
    }

    // 3) Relacionamentos
    $relacoes = [
        'categoria_id'    => ['c.categoria_id', 'Categoria', 'categorias'],
        'departamento_id' => ['s.departamento_id', 'Departamento', 'departamentos'],
        'tecnico_id'      => ['c.tecnico_id', 'Técnico', 'usuarios'],
    ];
    foreach ($relacoes as $campo => [$coluna, $rotulo, $tabela]) {
        if ($valores[$campo]) {
            $condicoes[] = "{$coluna} = ?";
            $parametros[] = $valores[$campo];
            $descricao[] = "{$rotulo}: " . buscar_valor("SELECT nome FROM {$tabela} WHERE id = ?", [$valores[$campo]]);
        }
    }

    // 4) Período de abertura (datas)
    if ($valores['de'] !== '') {
        $condicoes[] = 'c.aberto_em >= ?';
        $parametros[] = $valores['de'] . ' 00:00:00';
        $descricao[] = 'Abertos a partir de ' . formatar_data($valores['de']);
    }
    if ($valores['ate'] !== '') {
        $condicoes[] = 'c.aberto_em <= ?';
        $parametros[] = $valores['ate'] . ' 23:59:59';
        $descricao[] = 'Abertos até ' . formatar_data($valores['ate']);
    }

    // 5) Situação do prazo (SLA)
    if ($valores['prazo'] === 'fora') {
        $condicoes[] = SQL_FORA_PRAZO;
        $descricao[] = 'Prazo: fora do SLA';
    } elseif ($valores['prazo'] === 'dentro') {
        $condicoes[] = "(c.status <> 'Cancelado' AND COALESCE(c.resolvido_em, NOW()) <= c.prazo_em)";
        $descricao[] = 'Prazo: dentro do SLA';
    }

    return [
        'valores'    => $valores,
        'where'      => $condicoes ? 'WHERE ' . implode(' AND ', $condicoes) : '',
        'parametros' => $parametros,
        'descricao'  => $descricao ? implode(' | ', $descricao) : 'Sem filtros (todos os registros)',
    ];
}
