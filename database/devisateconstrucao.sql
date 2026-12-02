CREATE DATABASE IF NOT EXISTS devisateconstrucao

USE devisateconstrucao;

CREATE TABLE IF NOT EXISTS categorias (
    id_categoria INT          NOT NULL AUTO_INCREMENT,
    nome         VARCHAR(100) NOT NULL,
    descricao    VARCHAR(255),

    CONSTRAINT pk_categorias PRIMARY KEY (id_categoria),
    CONSTRAINT uq_categorias_nome UNIQUE (nome)
);

CREATE TABLE IF NOT EXISTS marcas (
    id_marca INT          NOT NULL AUTO_INCREMENT,
    nome     VARCHAR(100) NOT NULL,

    CONSTRAINT pk_marcas PRIMARY KEY (id_marca),
    CONSTRAINT uq_marcas_nome UNIQUE (nome)
);

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario         INT          NOT NULL AUTO_INCREMENT,
    nome               VARCHAR(120) NOT NULL,
    email              VARCHAR(120) NOT NULL,
    senha              VARCHAR(255) NOT NULL,
    perfil             ENUM('ADMIN', 'GERENTE', 'CLIENTE') NOT NULL DEFAULT 'CLIENTE',
    ativo              BOOLEAN      NOT NULL DEFAULT TRUE,
    data_criacao       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT pk_usuarios PRIMARY KEY (id_usuario),
    CONSTRAINT uq_usuarios_email UNIQUE (email),
    CONSTRAINT ck_usuarios_email CHECK (email LIKE '%_@_%._%'),
    CONSTRAINT ck_usuarios_nome CHECK (CHAR_LENGTH(TRIM(nome)) > 0)
);

CREATE TABLE IF NOT EXISTS clientes (
    id_cliente    INT          NOT NULL AUTO_INCREMENT,
    id_usuario    INT          NOT NULL,
    cpf_cnpj      VARCHAR(14)  NOT NULL,
    telefone      VARCHAR(20),
    endereco      VARCHAR(200),
    cidade        VARCHAR(80),
    estado        CHAR(2),
    data_cadastro DATE         NOT NULL DEFAULT (CURRENT_DATE),

    CONSTRAINT pk_clientes PRIMARY KEY (id_cliente),
    CONSTRAINT uq_clientes_usuario UNIQUE (id_usuario),
    CONSTRAINT uq_clientes_cpf_cnpj UNIQUE (cpf_cnpj),
    CONSTRAINT fk_clientes_usuarios
        FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario),
    CONSTRAINT ck_clientes_cpf_cnpj CHECK (cpf_cnpj REGEXP '^([0-9]{11}|[0-9]{14})$'),
    CONSTRAINT ck_clientes_estado CHECK (estado IS NULL OR estado REGEXP '^[A-Z]{2}$')
);

CREATE TABLE IF NOT EXISTS equipamentos (
    id_equipamento    INT           NOT NULL AUTO_INCREMENT,
    nome              VARCHAR(150)  NOT NULL,
    descricao         TEXT,
    modelo            VARCHAR(100),
    capacidade_litros INT,
    motor             VARCHAR(100),
    preco_dia         DECIMAL(10,2) NOT NULL,
    preco_promocional DECIMAL(10,2),
    promocao_inicio   DATE,
    promocao_fim      DATE,
    quantidade_total  INT           NOT NULL DEFAULT 0,
    ativo             BOOLEAN       NOT NULL DEFAULT TRUE,
    id_categoria      INT           NOT NULL,
    id_marca          INT           NOT NULL,

    CONSTRAINT pk_equipamentos PRIMARY KEY (id_equipamento),
    CONSTRAINT fk_equipamentos_categorias
        FOREIGN KEY (id_categoria) REFERENCES categorias (id_categoria),
    CONSTRAINT fk_equipamentos_marcas
        FOREIGN KEY (id_marca) REFERENCES marcas (id_marca),
    CONSTRAINT ck_equipamentos_preco CHECK (preco_dia >= 0),
    CONSTRAINT ck_equipamentos_capacidade CHECK (capacidade_litros IS NULL OR capacidade_litros > 0),
    CONSTRAINT ck_equipamentos_promo CHECK (
        (preco_promocional IS NULL AND promocao_inicio IS NULL AND promocao_fim IS NULL)
        OR
        (preco_promocional IS NOT NULL AND promocao_inicio IS NOT NULL AND promocao_fim IS NOT NULL
         AND preco_promocional >= 0
         AND preco_promocional < preco_dia
         AND promocao_fim >= promocao_inicio)
    ),
    CONSTRAINT ck_equipamentos_qtd CHECK (quantidade_total >= 0)
);

CREATE TABLE IF NOT EXISTS imagem_equipamentos (
    id_imagem      INT          NOT NULL AUTO_INCREMENT,
    id_equipamento INT          NOT NULL,
    caminho        VARCHAR(255) NOT NULL,
    ordem          INT          NOT NULL DEFAULT 1,

    CONSTRAINT pk_imagem_equipamentos PRIMARY KEY (id_imagem),
    CONSTRAINT uq_imagem_equipamentos_ordem UNIQUE (id_equipamento, ordem),
    CONSTRAINT fk_imagem_equipamentos_equipamentos
        FOREIGN KEY (id_equipamento) REFERENCES equipamentos (id_equipamento)
);

CREATE TABLE IF NOT EXISTS locacoes (
    id_locacao              INT           NOT NULL AUTO_INCREMENT,
    id_cliente              INT           NOT NULL,
    id_equipamento          INT           NOT NULL,
    quantidade              INT           NOT NULL,
    data_inicio             DATE          NOT NULL,
    data_prevista_devolucao DATE          NOT NULL,
    data_devolucao          DATE,
    preco_dia_contratado    DECIMAL(10,2) NOT NULL,
    valor_total             DECIMAL(12,2) NOT NULL,
    status                  ENUM('PENDENTE', 'ATIVA', 'DEVOLVIDA', 'CANCELADA') NOT NULL DEFAULT 'PENDENTE',
    observacao_devolucao    VARCHAR(255),
    data_criacao            DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao        DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT pk_locacoes PRIMARY KEY (id_locacao),
    CONSTRAINT fk_locacoes_clientes
        FOREIGN KEY (id_cliente) REFERENCES clientes (id_cliente),
    CONSTRAINT fk_locacoes_equipamentos
        FOREIGN KEY (id_equipamento) REFERENCES equipamentos (id_equipamento),
    CONSTRAINT ck_locacoes_qtd CHECK (quantidade > 0),
    CONSTRAINT ck_locacoes_prazo CHECK (data_prevista_devolucao >= data_inicio),
    CONSTRAINT ck_locacoes_devolucao CHECK (data_devolucao IS NULL OR data_devolucao >= data_inicio),
    CONSTRAINT ck_locacoes_status_devolucao CHECK ((status = 'DEVOLVIDA') = (data_devolucao IS NOT NULL)),
    CONSTRAINT ck_locacoes_valores CHECK (preco_dia_contratado >= 0 AND valor_total >= 0)
);

CREATE TABLE IF NOT EXISTS manutencoes (
    id_manutencao  INT           NOT NULL AUTO_INCREMENT,
    id_equipamento INT           NOT NULL,
    quantidade     INT           NOT NULL DEFAULT 1,
    tipo           ENUM('CORRETIVA', 'PREVENTIVA') NOT NULL,
    descricao      VARCHAR(255),
    data_agendada  DATE          NOT NULL,
    data_conclusao DATE,
    custo          DECIMAL(10,2) NOT NULL DEFAULT 0,
    status         ENUM('AGENDADA', 'EM_ANDAMENTO', 'CONCLUIDA', 'CANCELADA') NOT NULL DEFAULT 'AGENDADA',

    CONSTRAINT pk_manutencoes PRIMARY KEY (id_manutencao),
    CONSTRAINT fk_manutencoes_equipamentos
        FOREIGN KEY (id_equipamento) REFERENCES equipamentos (id_equipamento),
    CONSTRAINT ck_manutencoes_qtd CHECK (quantidade > 0),
    CONSTRAINT ck_manutencoes_custo CHECK (custo >= 0),
    CONSTRAINT ck_manutencoes_datas CHECK (data_conclusao IS NULL OR data_conclusao >= data_agendada),
    CONSTRAINT ck_manutencoes_status_conclusao CHECK ((status = 'CONCLUIDA') = (data_conclusao IS NOT NULL))
);

CREATE OR REPLACE VIEW vw_locacoes_atrasadas AS
SELECT
    l.id_locacao,
    c.id_cliente,
    u.nome                                              AS cliente,
    e.id_equipamento,
    e.nome                                              AS equipamento,
    l.quantidade,
    l.data_inicio,
    l.data_prevista_devolucao,
    DATEDIFF(CURRENT_DATE, l.data_prevista_devolucao)   AS dias_atraso
FROM locacoes l
JOIN clientes     c ON c.id_cliente     = l.id_cliente
JOIN usuarios     u ON u.id_usuario     = c.id_usuario
JOIN equipamentos e ON e.id_equipamento = l.id_equipamento
WHERE l.status = 'ATIVA'
  AND l.data_prevista_devolucao < CURRENT_DATE;

CREATE OR REPLACE VIEW vw_estoque_disponivel AS
SELECT
    e.id_equipamento,
    e.nome,
    e.quantidade_total,
    COALESCE(loc.qtd_locada, 0)      AS quantidade_locada,
    COALESCE(man.qtd_manutencao, 0)  AS quantidade_em_manutencao,
    e.quantidade_total
        - COALESCE(loc.qtd_locada, 0)
        - COALESCE(man.qtd_manutencao, 0) AS quantidade_disponivel
FROM equipamentos e
LEFT JOIN (
    SELECT id_equipamento, SUM(quantidade) AS qtd_locada
    FROM locacoes
    WHERE status = 'ATIVA'
    GROUP BY id_equipamento
) loc ON loc.id_equipamento = e.id_equipamento
LEFT JOIN (
    SELECT id_equipamento, SUM(quantidade) AS qtd_manutencao
    FROM manutencoes
    WHERE status = 'EM_ANDAMENTO'
    GROUP BY id_equipamento
) man ON man.id_equipamento = e.id_equipamento
WHERE e.ativo = TRUE;


CREATE TABLE promocoes (
    id_promocao       INT           AUTO_INCREMENT,
    id_equipamento    INT           NOT NULL,
    preco_promocional DECIMAL(10,2) NOT NULL,
    data_inicio       DATE          NOT NULL,
    data_fim          DATE          NOT NULL,
    ativo             BOOLEAN       NOT NULL DEFAULT TRUE,

    CONSTRAINT pk_promocoes PRIMARY KEY (id_promocao),
    CONSTRAINT fk_promocoes_equipamentos
        FOREIGN KEY (id_equipamento) REFERENCES equipamentos (id_equipamento),
    CONSTRAINT ck_promocoes_preco CHECK (preco_promocional >= 0),
    CONSTRAINT ck_promocoes_datas CHECK (data_fim >= data_inicio)
);

ALTER TABLE equipamentos DROP CHECK ck_equipamentos_qtd;

ALTER TABLE equipamentos
    CHANGE quantidade_total quantidade_disponivel INT NOT NULL DEFAULT 0;

ALTER TABLE equipamentos
    ADD COLUMN quantidade_total INT NOT NULL DEFAULT 0
    AFTER quantidade_disponivel;

ALTER TABLE equipamentos
    DROP COLUMN preco_promocional,
    DROP COLUMN promocao_inicio,
    DROP COLUMN promocao_fim;


CREATE VIEW vw_promocoes_ativas as
SELECT id_equipamento, preco_promocional AS preco_promocao
    FROM promocoes
    WHERE ativo = 1
    AND CURRENT_DATE BETWEEN data_inicio AND data_fim;

CREATE OR REPLACE VIEW vw_mostrar_equipamentos AS
SELECT
    e.id_equipamento,
    e.nome,
    e.descricao,
    e.modelo,
    e.motor,
    e.preco_dia,
    p.preco_promocao,
    e.quantidade_total AS total,
    e.quantidade_disponivel AS disponivel,
    e.id_categoria,
    c.nome AS categoria,
    e.id_marca,
    m.nome AS marca,
    ie.caminho AS imagem
FROM equipamentos e
JOIN categorias c ON c.id_categoria = e.id_categoria
JOIN marcas m     ON m.id_marca = e.id_marca
LEFT JOIN vw_promocoes_ativas p ON p.id_equipamento = e.id_equipamento
LEFT JOIN imagem_equipamentos ie ON ie.id_equipamento = e.id_equipamento
WHERE e.ativo = 1
  AND (ie.ordem IS NULL OR ie.ordem = 1);

CREATE OR REPLACE VIEW vw_equipamentos_admin AS
SELECT
    e.id_equipamento,
    e.nome,
    e.modelo,
    e.preco_dia,
    p.preco_promocao,
    e.quantidade_total AS total,
    e.quantidade_disponivel AS disponivel,
    e.ativo,
    c.nome AS categoria,
    m.nome AS marca,
    ie.caminho AS imagem
FROM equipamentos e
JOIN categorias c ON c.id_categoria = e.id_categoria
JOIN marcas m     ON m.id_marca = e.id_marca
LEFT JOIN vw_promocoes_ativas p ON p.id_equipamento = e.id_equipamento
LEFT JOIN imagem_equipamentos ie ON ie.id_equipamento = e.id_equipamento
                                AND ie.ordem = 1;

create or replace view vw_mostrar_clientes as
SELECT
    u.id_usuario,
    u.nome,
    u.email,
    u.perfil,
    u.ativo,
    c.cpf_cnpj AS documento,
    c.telefone,
    c.cidade,
    c.estado,
    (SELECT COUNT(*) AS total_ativo
		FROM usuarios
		WHERE ativo = 1) as total_ativo
FROM usuarios u
LEFT JOIN clientes c
    ON u.id_usuario = c.id_usuario;

    

CREATE OR REPLACE VIEW vw_promocoes_cards AS
SELECT
    p.id_promocao,
    p.id_equipamento,
    e.nome,
    e.preco_dia,
    p.preco_promocional,
    p.data_inicio,
    p.data_fim,
    p.ativo
FROM promocoes p
INNER JOIN equipamentos e ON e.id_equipamento = p.id_equipamento;