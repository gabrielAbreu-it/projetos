<?php
/** Consultas do relatório consolidado (usadas na tela e no PDF). */
require_once APP_ROOT . '/chamados/_funcoes.php';

/** Período (padrão: últimos 90 dias) e departamento opcional. */
function filtros_relatorio(array $get): array
{
    $de = data_valida(texto($get, 'de')) ? texto($get, 'de') : date('Y-m-d', strtotime('-90 days'));
    $ate = data_valida(texto($get, 'ate')) ? texto($get, 'ate') : date('Y-m-d');
    if ($de > $ate) {
        [$de, $ate] = [$ate, $de];
    }
    $departamento = inteiro($get, 'departamento_id');

    $where = 'WHERE c.aberto_em BETWEEN ? AND ?';
    $parametros = [$de . ' 00:00:00', $ate . ' 23:59:59'];
    $descricao = 'Chamados abertos de ' . formatar_data($de) . ' a ' . formatar_data($ate);

    if ($departamento) {
        $where .= ' AND s.departamento_id = ?';
        $parametros[] = $departamento;
        $descricao .= ' | Departamento: ' . buscar_valor('SELECT nome FROM departamentos WHERE id = ?', [$departamento]);
    }

    return [
        'valores'    => ['de' => $de, 'ate' => $ate, 'departamento_id' => $departamento],
        'where'      => $where,
        'parametros' => $parametros,
        'descricao'  => $descricao,
    ];
}

/** Indicadores calculados em todas as visões do relatório. */
function colunas_indicadores(): string
{
    return "COUNT(*) AS total,
            COALESCE(SUM(c.status = 'Resolvido'), 0) AS resolvidos,
            COALESCE(SUM(c.status NOT IN ('Resolvido', 'Cancelado')), 0) AS pendentes,
            COALESCE(SUM(c.status = 'Cancelado'), 0) AS cancelados,
            COALESCE(SUM(c.status = 'Resolvido' AND c.resolvido_em <= c.prazo_em), 0) AS no_prazo,
            AVG(CASE WHEN c.status = 'Resolvido'
                     THEN TIMESTAMPDIFF(MINUTE, c.aberto_em, c.resolvido_em) / 60 END) AS media_horas,
            COALESCE(SUM(h.minutos), 0) AS minutos";
}

/** Junções do relatório, incluindo o tempo trabalhado somado por chamado. */
function juncoes_relatorio(): string
{
    return SQL_JUNCOES_CHAMADO . '
  LEFT JOIN (SELECT chamado_id, SUM(tempo_gasto_min) AS minutos FROM interacoes GROUP BY chamado_id) h
         ON h.chamado_id = c.id';
}

function resumo_geral(array $f): array
{
    return buscar_um('SELECT ' . colunas_indicadores() . juncoes_relatorio() . " {$f['where']}", $f['parametros']);
}

/** Consolidação agrupada por categoria, técnico, departamento ou status. */
function resumo_por(string $visao, array $f): array
{
    $visoes = [
        'categoria'    => ['cat.nome', 'cat.id, cat.nome'],
        'tecnico'      => ["COALESCE(t.nome, 'Não atribuído')", 't.id, t.nome'],
        'departamento' => ['d.nome', 'd.id, d.nome'],
        'status'       => ['c.status', 'c.status'],
    ];
    [$rotulo, $grupo] = $visoes[$visao];

    return buscar_todos(
        "SELECT {$rotulo} AS grupo, " . colunas_indicadores() . juncoes_relatorio()
        . " {$f['where']} GROUP BY {$grupo} ORDER BY total DESC, grupo",
        $f['parametros']
    );
}
