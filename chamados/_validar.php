<?php
/**
 * Lê e valida o formulário de chamado. Retorna [dados, erros].
 * $atual é o registro existente (edição) ou null (abertura).
 * O solicitante não pode definir quem solicita, o técnico nem o status.
 */
function validar_chamado(array $post, ?array $atual = null): array
{
    $dados = [
        'titulo'         => texto($post, 'titulo'),
        'descricao'      => texto($post, 'descricao'),
        'categoria_id'   => inteiro($post, 'categoria_id'),
        'equipamento_id' => inteiro($post, 'equipamento_id'),
        'prioridade'     => opcao($post, 'prioridade', PRIORIDADES),
    ];

    if (eh_equipe()) {
        $dados['solicitante_id'] = inteiro($post, 'solicitante_id');
        $dados['tecnico_id'] = inteiro($post, 'tecnico_id');
        $dados['status'] = opcao($post, 'status', STATUS_CHAMADO);
    } else {
        $dados['solicitante_id'] = $atual ? (int) $atual['solicitante_id'] : usuario()['id'];
        $dados['tecnico_id'] = (int) ($atual['tecnico_id'] ?? 0);
        $dados['status'] = $atual['status'] ?? 'Aberto';
    }
    $erros = [];

    validar_texto($erros, 'titulo', 'Título', $dados['titulo'], 120);
    validar_texto($erros, 'descricao', 'Descrição', $dados['descricao'], 5000);

    if ($dados['prioridade'] === '') {
        $erros['prioridade'] = 'Selecione a prioridade.';
    }
    if ($dados['status'] === '') {
        $erros['status'] = 'Selecione o status.';
    }
    if (!array_key_exists($dados['categoria_id'], opcoes_categorias($atual))) {
        $erros['categoria_id'] = 'Selecione uma categoria.';
    }
    if (!array_key_exists($dados['solicitante_id'], opcoes_solicitantes($atual))) {
        $erros['solicitante_id'] = 'Selecione o solicitante.';
    }
    if ($dados['equipamento_id'] && !array_key_exists($dados['equipamento_id'], opcoes_equipamentos($atual))) {
        $erros['equipamento_id'] = 'Equipamento inválido.';
    }
    if ($dados['tecnico_id'] && !array_key_exists($dados['tecnico_id'], opcoes_tecnicos($atual))) {
        $erros['tecnico_id'] = 'Técnico inválido.';
    }
    if (eh_equipe() && !$dados['tecnico_id']
        && in_array($dados['status'], ['Em andamento', 'Aguardando', 'Resolvido'], true)) {
        $erros['tecnico_id'] = "Informe o técnico responsável para o status \"{$dados['status']}\".";
    }

    return [$dados, $erros];
}

/* Opções dos selects: registros ativos, mais o valor já gravado no chamado. */

function opcoes_categorias(?array $atual): array
{
    $linhas = buscar_todos(
        'SELECT id, nome, sla_horas FROM categorias WHERE ativo = 1 OR id = ? ORDER BY nome',
        [(int) ($atual['categoria_id'] ?? 0)]
    );
    $opcoes = [];
    foreach ($linhas as $l) {
        $opcoes[$l['id']] = "{$l['nome']} (prazo de {$l['sla_horas']} h)";
    }
    return $opcoes;
}

function opcoes_solicitantes(?array $atual): array
{
    if (!eh_equipe()) {
        $id = $atual ? (int) $atual['solicitante_id'] : usuario()['id'];
        return [$id => usuario()['nome']];
    }
    return array_column(
        buscar_todos('SELECT id, nome FROM usuarios WHERE ativo = 1 OR id = ? ORDER BY nome', [(int) ($atual['solicitante_id'] ?? 0)]),
        'nome',
        'id'
    );
}

function opcoes_tecnicos(?array $atual): array
{
    return array_column(
        buscar_todos(
            "SELECT id, nome FROM usuarios
              WHERE (ativo = 1 AND perfil IN ('admin', 'tecnico')) OR id = ? ORDER BY nome",
            [(int) ($atual['tecnico_id'] ?? 0)]
        ),
        'nome',
        'id'
    );
}

/** O solicitante só pode indicar equipamentos do próprio departamento. */
function opcoes_equipamentos(?array $atual): array
{
    $condicao = "e.status <> 'Baixado'";
    $parametros = [];
    if (!eh_equipe()) {
        $condicao .= ' AND e.departamento_id = ?';
        $parametros[] = usuario()['departamento_id'];
    }
    $parametros[] = (int) ($atual['equipamento_id'] ?? 0);

    $linhas = buscar_todos(
        "SELECT e.id, e.patrimonio, e.tipo, e.marca, e.modelo, d.sigla
           FROM equipamentos e JOIN departamentos d ON d.id = e.departamento_id
          WHERE ({$condicao}) OR e.id = ?
          ORDER BY e.patrimonio",
        $parametros
    );
    $opcoes = [];
    foreach ($linhas as $l) {
        $opcoes[$l['id']] = "{$l['patrimonio']} · {$l['tipo']} {$l['marca']} {$l['modelo']} ({$l['sigla']})";
    }
    return $opcoes;
}

function sla_da_categoria(int $categoriaId): int
{
    return (int) buscar_valor('SELECT sla_horas FROM categorias WHERE id = ?', [$categoriaId]);
}
