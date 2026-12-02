-- =====================================================================
-- Help Desk de TI - Estrutura do banco de dados
-- Compatível com MySQL 5.7+, MySQL 8 e MariaDB 10.4+ (XAMPP)
-- ATENÇÃO: este script apaga e recria as tabelas do sistema.
-- Em servidor compartilhado (sem permissão para CREATE DATABASE),
-- remova as duas linhas abaixo e selecione o seu banco antes de executar.
-- =====================================================================
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS helpdesk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE helpdesk;

DROP TABLE IF EXISTS interacoes;
DROP TABLE IF EXISTS chamados;
DROP TABLE IF EXISTS equipamentos;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS departamentos;

-- ---------------------------------------------------------------------
CREATE TABLE departamentos (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador do departamento',
    nome         VARCHAR(80)  NOT NULL COMMENT 'Nome do departamento',
    sigla        VARCHAR(10)  NOT NULL COMMENT 'Sigla do departamento',
    localizacao  VARCHAR(100) NULL     COMMENT 'Bloco, andar ou sala',
    ramal        VARCHAR(10)  NULL     COMMENT 'Ramal telefônico',
    ativo        TINYINT(1)   NOT NULL DEFAULT 1 COMMENT '1 = ativo, 0 = inativo',
    criado_em    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Data do cadastro',
    PRIMARY KEY (id),
    UNIQUE KEY uk_departamentos_nome (nome),
    UNIQUE KEY uk_departamentos_sigla (sigla)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Setores da organização';

-- ---------------------------------------------------------------------
CREATE TABLE usuarios (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador do usuário',
    departamento_id  INT UNSIGNED NOT NULL COMMENT 'Departamento do usuário',
    nome             VARCHAR(100) NOT NULL COMMENT 'Nome completo',
    email            VARCHAR(120) NOT NULL COMMENT 'E-mail usado no login',
    senha_hash       VARCHAR(255) NOT NULL COMMENT 'Hash da senha (password_hash)',
    perfil           ENUM('admin','tecnico','solicitante') NOT NULL DEFAULT 'solicitante' COMMENT 'Nível de acesso',
    ativo            TINYINT(1)   NOT NULL DEFAULT 1 COMMENT '1 = pode acessar o sistema',
    tentativas_login TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Falhas de login consecutivas',
    bloqueado_ate    DATETIME     NULL COMMENT 'Fim do bloqueio temporário',
    ultimo_acesso    DATETIME     NULL COMMENT 'Último login bem-sucedido',
    criado_em        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Data do cadastro',
    PRIMARY KEY (id),
    UNIQUE KEY uk_usuarios_email (email),
    KEY idx_usuarios_departamento (departamento_id),
    CONSTRAINT fk_usuarios_departamento FOREIGN KEY (departamento_id)
        REFERENCES departamentos (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Pessoas que acessam o sistema';

-- ---------------------------------------------------------------------
CREATE TABLE categorias (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador da categoria',
    nome       VARCHAR(60)  NOT NULL COMMENT 'Nome da categoria',
    descricao  VARCHAR(200) NULL     COMMENT 'Quando usar a categoria',
    sla_horas  SMALLINT UNSIGNED NOT NULL DEFAULT 24 COMMENT 'Prazo de atendimento em horas corridas',
    ativo      TINYINT(1)   NOT NULL DEFAULT 1 COMMENT '1 = disponível para novos chamados',
    PRIMARY KEY (id),
    UNIQUE KEY uk_categorias_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Classificação dos chamados e respectivo SLA';

-- ---------------------------------------------------------------------
CREATE TABLE equipamentos (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador do equipamento',
    departamento_id INT UNSIGNED NOT NULL COMMENT 'Departamento onde está alocado',
    patrimonio      VARCHAR(20)  NOT NULL COMMENT 'Número de patrimônio',
    tipo            ENUM('Computador','Notebook','Monitor','Impressora','Rede','Outro') NOT NULL COMMENT 'Tipo do equipamento',
    marca           VARCHAR(50)  NOT NULL COMMENT 'Fabricante',
    modelo          VARCHAR(80)  NOT NULL COMMENT 'Modelo',
    data_aquisicao  DATE         NULL COMMENT 'Data da compra',
    valor           DECIMAL(10,2) NULL COMMENT 'Valor de aquisição em reais',
    status          ENUM('Em uso','Em estoque','Em manutenção','Baixado') NOT NULL DEFAULT 'Em uso' COMMENT 'Situação atual',
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Data do cadastro',
    PRIMARY KEY (id),
    UNIQUE KEY uk_equipamentos_patrimonio (patrimonio),
    KEY idx_equipamentos_departamento (departamento_id),
    CONSTRAINT fk_equipamentos_departamento FOREIGN KEY (departamento_id)
        REFERENCES departamentos (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Inventário de ativos de TI';

-- ---------------------------------------------------------------------
CREATE TABLE chamados (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Número do chamado',
    solicitante_id INT UNSIGNED NOT NULL COMMENT 'Usuário que pediu atendimento',
    tecnico_id     INT UNSIGNED NULL     COMMENT 'Técnico responsável',
    categoria_id   INT UNSIGNED NOT NULL COMMENT 'Categoria do chamado',
    equipamento_id INT UNSIGNED NULL     COMMENT 'Equipamento relacionado',
    titulo         VARCHAR(120) NOT NULL COMMENT 'Resumo do problema',
    descricao      TEXT         NOT NULL COMMENT 'Descrição detalhada',
    prioridade     ENUM('Baixa','Média','Alta','Crítica') NOT NULL DEFAULT 'Média' COMMENT 'Urgência do atendimento',
    status         ENUM('Aberto','Em andamento','Aguardando','Resolvido','Cancelado') NOT NULL DEFAULT 'Aberto' COMMENT 'Situação do chamado',
    aberto_em      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Data e hora da abertura',
    prazo_em       DATETIME     NOT NULL COMMENT 'Prazo calculado: abertura + SLA da categoria',
    resolvido_em   DATETIME     NULL COMMENT 'Data e hora da solução',
    atualizado_em  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Última alteração',
    PRIMARY KEY (id),
    KEY idx_chamados_solicitante (solicitante_id),
    KEY idx_chamados_tecnico (tecnico_id),
    KEY idx_chamados_categoria (categoria_id),
    KEY idx_chamados_equipamento (equipamento_id),
    KEY idx_chamados_status (status),
    KEY idx_chamados_aberto_em (aberto_em),
    CONSTRAINT fk_chamados_solicitante FOREIGN KEY (solicitante_id)
        REFERENCES usuarios (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_chamados_tecnico FOREIGN KEY (tecnico_id)
        REFERENCES usuarios (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_chamados_categoria FOREIGN KEY (categoria_id)
        REFERENCES categorias (id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_chamados_equipamento FOREIGN KEY (equipamento_id)
        REFERENCES equipamentos (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Solicitações de suporte';

-- ---------------------------------------------------------------------
CREATE TABLE interacoes (
    id              INT UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Identificador da interação',
    chamado_id      INT UNSIGNED NOT NULL COMMENT 'Chamado comentado',
    usuario_id      INT UNSIGNED NOT NULL COMMENT 'Autor da interação',
    mensagem        TEXT         NOT NULL COMMENT 'Texto registrado',
    interna         TINYINT(1)   NOT NULL DEFAULT 0 COMMENT '1 = visível só para a equipe de TI',
    tempo_gasto_min SMALLINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Minutos trabalhados nesta interação',
    criado_em       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Data do registro',
    atualizado_em   DATETIME     NULL COMMENT 'Data da última edição',
    PRIMARY KEY (id),
    KEY idx_interacoes_chamado (chamado_id),
    KEY idx_interacoes_usuario (usuario_id),
    CONSTRAINT fk_interacoes_chamado FOREIGN KEY (chamado_id)
        REFERENCES chamados (id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_interacoes_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Histórico de atendimento de cada chamado';
