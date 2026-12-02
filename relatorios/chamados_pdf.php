<?php
/** Listagem de chamados em PDF, respeitando os mesmos filtros da tela. */
require dirname(__DIR__) . '/includes/init.php';
require APP_ROOT . '/chamados/_filtros.php';
require APP_ROOT . '/includes/pdf.php';
exigir_login();

$f = filtros_chamados($_GET);
$ordens = [
    'recentes' => 'c.aberto_em DESC',
    'antigos'  => 'c.aberto_em ASC',
    'prazo'    => 'c.prazo_em ASC',
    'urgentes' => "FIELD(c.prioridade, 'Crítica', 'Alta', 'Média', 'Baixa'), c.prazo_em",
];
$ordem = $ordens[opcao($_GET, 'ordem', array_keys($ordens)) ?: 'recentes'];

$chamados = buscar_todos(
    'SELECT c.id, c.titulo, c.prioridade, c.status, c.aberto_em, c.prazo_em,
            s.nome AS solicitante, d.sigla, cat.nome AS categoria, t.nome AS tecnico, '
    . SQL_FORA_PRAZO . ' AS fora_prazo'
    . SQL_JUNCOES_CHAMADO . " {$f['where']} ORDER BY {$ordem}, c.id DESC",
    $f['parametros']
);

$pdf = new RelatorioPdf('Listagem de chamados', 'Filtros: ' . $f['descricao']);
$pdf->tabela(
    [
        ['Nº', 10, 'C'], ['Título', 71, 'L'], ['Solicitante', 38, 'L'], ['Categoria', 34, 'L'],
        ['Técnico', 30, 'L'], ['Prioridade', 18, 'C'], ['Status', 23, 'C'], ['Abertura', 25, 'C'], ['Prazo', 28, 'C'],
    ],
    array_map(fn ($c) => [
        $c['id'],
        $c['titulo'],
        "{$c['solicitante']} ({$c['sigla']})",
        $c['categoria'],
        $c['tecnico'] ?? '-',
        $c['prioridade'],
        $c['status'],
        formatar_data($c['aberto_em'], 'd/m/y H:i'),
        formatar_data($c['prazo_em'], 'd/m/y H:i') . ($c['fora_prazo'] ? ' *' : ''),
    ], $chamados)
);

$fora = count(array_filter($chamados, fn ($c) => $c['fora_prazo']));
$pdf->linhaResumo('Total de chamados: ' . count($chamados) . "   |   Fora do prazo (*): {$fora}");
$pdf->Output('I', 'chamados.pdf');
