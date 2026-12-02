<?php
/** Listas fixas do domínio (espelham os campos ENUM do banco). */

const PERFIS = [
    'admin'       => 'Administrador',
    'tecnico'     => 'Técnico',
    'solicitante' => 'Solicitante',
];

const PRIORIDADES = ['Baixa', 'Média', 'Alta', 'Crítica'];

const STATUS_CHAMADO = ['Aberto', 'Em andamento', 'Aguardando', 'Resolvido', 'Cancelado'];

const STATUS_ENCERRADOS = ['Resolvido', 'Cancelado'];

const TIPOS_EQUIPAMENTO = ['Computador', 'Notebook', 'Monitor', 'Impressora', 'Rede', 'Outro'];

const STATUS_EQUIPAMENTO = ['Em uso', 'Em estoque', 'Em manutenção', 'Baixado'];
