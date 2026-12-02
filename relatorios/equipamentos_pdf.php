<?php
/** Inventário de equipamentos em PDF, respeitando os mesmos filtros da tela. */
require dirname(__DIR__) . '/includes/init.php';
require APP_ROOT . '/equipamentos/_filtros.php';
require APP_ROOT . '/includes/pdf.php';
exigir_perfil('admin', 'tecnico');

$f = filtros_equipamentos($_GET);
$equipamentos = buscar_todos(
    "SELECT e.*, d.nome AS departamento
       FROM equipamentos e JOIN departamentos d ON d.id = e.departamento_id
       {$f['where']} ORDER BY d.nome, e.patrimonio",
    $f['parametros']
);

$pdf = new RelatorioPdf('Inventário de equipamentos', 'Filtros: ' . $f['descricao']);
$pdf->tabela(
    [
        ['Patrimônio', 25, 'L'], ['Tipo', 27, 'L'], ['Marca', 30, 'L'], ['Modelo', 55, 'L'],
        ['Departamento', 55, 'L'], ['Aquisição', 22, 'C'], ['Situação', 33, 'C'], ['Valor', 30, 'R'],
    ],
    array_map(fn ($e) => [
        $e['patrimonio'], $e['tipo'], $e['marca'], $e['modelo'], $e['departamento'],
        $e['data_aquisicao'] ? formatar_data($e['data_aquisicao']) : '-',
        $e['status'],
        $e['valor'] === null ? '-' : formatar_moeda($e['valor']),
    ], $equipamentos)
);

$valorTotal = array_sum(array_map(fn ($e) => (float) $e['valor'], $equipamentos));
$pdf->linhaResumo('Total de equipamentos: ' . count($equipamentos) . '   |   Valor total: ' . formatar_moeda($valorTotal));
$pdf->Output('I', 'equipamentos.pdf');
