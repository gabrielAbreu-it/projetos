<?php
/** Regras de acesso aos chamados e às interações. */

/** Condição SQL que identifica um chamado fora do prazo (SLA estourado). */
const SQL_FORA_PRAZO = "(c.status <> 'Cancelado' AND COALESCE(c.resolvido_em, NOW()) > c.prazo_em)";

/** Junções usadas nas telas e relatórios de chamados. */
const SQL_JUNCOES_CHAMADO = '
       FROM chamados c
       JOIN usuarios s        ON s.id = c.solicitante_id
       JOIN departamentos d   ON d.id = s.departamento_id
       JOIN categorias cat    ON cat.id = c.categoria_id
  LEFT JOIN usuarios t        ON t.id = c.tecnico_id
  LEFT JOIN equipamentos eq   ON eq.id = c.equipamento_id';

/**
 * Carrega um chamado respeitando o perfil: o solicitante só enxerga os próprios.
 * Encerra com 404 se não existir ou não houver acesso.
 */
function carregar_chamado(int $id): array
{
    $chamado = buscar_um(
        'SELECT c.*, s.nome AS solicitante, d.nome AS departamento, cat.nome AS categoria, t.nome AS tecnico,
                eq.patrimonio, eq.marca, eq.modelo, ' . SQL_FORA_PRAZO . ' AS fora_prazo'
        . SQL_JUNCOES_CHAMADO . ' WHERE c.id = ?',
        [$id]
    );

    if (!$chamado || (!eh_equipe() && (int) $chamado['solicitante_id'] !== usuario()['id'])) {
        nao_encontrado();
    }
    return $chamado;
}

function chamado_encerrado(array $chamado): bool
{
    return in_array($chamado['status'], STATUS_ENCERRADOS, true);
}

/** A equipe edita qualquer chamado; o solicitante só enquanto estiver "Aberto". */
function pode_editar_chamado(array $chamado): bool
{
    return eh_equipe()
        || ((int) $chamado['solicitante_id'] === usuario()['id'] && $chamado['status'] === 'Aberto');
}

function pode_comentar(array $chamado): bool
{
    return eh_equipe() || !chamado_encerrado($chamado);
}

/** Administrador altera qualquer interação; os demais, apenas as próprias. */
function pode_alterar_interacao(array $interacao, array $chamado): bool
{
    if (tem_perfil('admin')) {
        return true;
    }
    if ((int) $interacao['usuario_id'] !== usuario()['id']) {
        return false;
    }
    return eh_equipe() || (!$interacao['interna'] && !chamado_encerrado($chamado));
}
