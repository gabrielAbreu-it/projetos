<?php
/** Relatório consolidado de atendimento em PDF. */
require dirname(__DIR__) . '/includes/init.php';
require __DIR__ . '/_consultas.php';
require APP_ROOT . '/includes/pdf.php';
exigir_perfil('admin', 'tecnico');

$f = filtros_relatorio($_GET);
$geral = resumo_geral($f);

$pdf = new RelatorioPdf('Relatório consolidado de atendimento', $f['descricao']);

$sla = $geral['resolvidos'] ? percentual((int) $geral['no_prazo'], (int) $geral['resolvidos']) . '%' : '-';
$media = $geral['media_horas'] === null ? '-' : formatar_horas($geral['media_horas']);
$pdf->linhaResumo(
    "Total: {$geral['total']}   |   Resolvidos: {$geral['resolvidos']}   |   Pendentes: {$geral['pendentes']}"
    . "   |   Cancelados: {$geral['cancelados']}   |   SLA cumprido: {$sla}   |   Tempo médio de solução: {$media}"
);

$visoes = [
    'status'       => 'Status',
    'categoria'    => 'Categoria',
    'tecnico'      => 'Técnico',
    'departamento' => 'Departamento',
];
foreach ($visoes as $visao => $rotulo) {
    $pdf->secao('Por ' . mb_strtolower($rotulo));
    $pdf->tabela(
        [
            [$rotulo, 79, 'L'], ['Total', 22, 'R'], ['Resolvidos', 25, 'R'], ['Pendentes', 25, 'R'],
            ['Cancelados', 25, 'R'], ['SLA cumprido', 31, 'R'], ['Tempo médio', 35, 'R'], ['Horas trabalhadas', 35, 'R'],
        ],
        array_map(fn ($l) => [
            $l['grupo'], $l['total'], $l['resolvidos'], $l['pendentes'], $l['cancelados'],
            $l['resolvidos'] ? percentual((int) $l['no_prazo'], (int) $l['resolvidos']) . '%' : '-',
            $l['media_horas'] === null ? '-' : formatar_horas($l['media_horas']),
            formatar_horas($l['minutos'] / 60),
        ], resumo_por($visao, $f))
    );
}

$pdf->Output('I', 'relatorio-consolidado.pdf');
