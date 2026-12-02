<?php
/** Lê e valida o formulário de interação. Retorna [dados, erros]. */
function validar_interacao(array $post): array
{
    $tempo = texto($post, 'tempo_gasto_min');
    $dados = [
        'mensagem'        => texto($post, 'mensagem'),
        // Somente a equipe de TI registra notas internas e tempo gasto.
        'interna'         => eh_equipe() && isset($post['interna']) ? 1 : 0,
        'tempo_gasto_min' => eh_equipe() ? ($tempo === '' ? '0' : $tempo) : '0',
    ];
    $erros = [];

    validar_texto($erros, 'mensagem', 'Comentário', $dados['mensagem'], 5000);

    if (!ctype_digit($dados['tempo_gasto_min']) || (int) $dados['tempo_gasto_min'] > 1440) {
        $erros['tempo_gasto_min'] = 'O tempo gasto deve estar entre 0 e 1440 minutos.';
    }

    return [$dados, $erros];
}
