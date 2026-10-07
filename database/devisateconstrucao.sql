CREATE DATABASE IF NOT EXISTS devisateconstrucao;

USE devisateconstrucao;

CREATE TABLE categorias (
    id_categoria INT          AUTO_INCREMENT,
    nome         VARCHAR(100) NOT NULL,
    descricao    VARCHAR(255),

    CONSTRAINT pk_categorias PRIMARY KEY (id_categoria),
    CONSTRAINT uq_categorias_nome UNIQUE (nome)
);

CREATE TABLE marcas (
    id_marca INT          AUTO_INCREMENT,
    nome     VARCHAR(100) NOT NULL,

    CONSTRAINT pk_marcas PRIMARY KEY (id_marca),
    CONSTRAINT uq_marcas_nome UNIQUE (nome)
);

-- ---------------------------------------------------------------------
-- Pessoas
-- usuarios = quem faz LOGIN (admin, gerente ou cliente)
-- clientes = dados cadastrais de quem tem perfil CLIENTE
-- ---------------------------------------------------------------------
CREATE TABLE usuarios (
    id_usuario   INT          AUTO_INCREMENT,
    nome         VARCHAR(120) NOT NULL,
    email        VARCHAR(120) NOT NULL,
    senha        VARCHAR(255) NOT NULL,  -- guardar o resultado de password_hash()
    perfil       ENUM('ADMIN', 'GERENTE', 'CLIENTE') NOT NULL DEFAULT 'CLIENTE',
    ativo        BOOLEAN      NOT NULL DEFAULT TRUE,
    data_criacao DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_usuarios PRIMARY KEY (id_usuario),
    CONSTRAINT uq_usuarios_email UNIQUE (email)
);

CREATE TABLE clientes (
    id_cliente    INT          AUTO_INCREMENT,
    id_usuario    INT          NOT NULL,
    cpf_cnpj      VARCHAR(14)  NOT NULL,  -- somente dígitos; a máscara é aplicada na tela
    telefone      VARCHAR(20),
    endereco      VARCHAR(200),
    cidade        VARCHAR(80),
    estado        CHAR(2),
    data_cadastro DATE         NOT NULL DEFAULT (CURRENT_DATE),

    CONSTRAINT pk_clientes PRIMARY KEY (id_cliente),
    CONSTRAINT uq_clientes_usuario UNIQUE (id_usuario),
    CONSTRAINT uq_clientes_cpf_cnpj UNIQUE (cpf_cnpj),
    CONSTRAINT fk_clientes_usuarios
        FOREIGN KEY (id_usuario) REFERENCES usuarios (id_usuario)
);

-- ---------------------------------------------------------------------
-- Catálogo (cada linha é um modelo de equipamento, com estoque por quantidade)
-- ---------------------------------------------------------------------
CREATE TABLE equipamentos (
    id_equipamento    INT           AUTO_INCREMENT,
    nome              VARCHAR(150)  NOT NULL,
    descricao         TEXT,
    modelo            VARCHAR(100),
    capacidade_litros INT,                         -- só para alguns equipamentos
    motor             VARCHAR(100),                -- só para alguns equipamentos
    preco_dia         DECIMAL(10,2) NOT NULL,
    preco_promocional DECIMAL(10,2),               -- opcional
    promocao_inicio   DATE,
    promocao_fim      DATE,
    quantidade_total  INT           NOT NULL DEFAULT 0,
    ativo             BOOLEAN       NOT NULL DEFAULT TRUE,  -- em vez de apagar, desative
    id_categoria      INT           NOT NULL,
    id_marca          INT           NOT NULL,

    CONSTRAINT pk_equipamentos PRIMARY KEY (id_equipamento),
    CONSTRAINT fk_equipamentos_categorias
        FOREIGN KEY (id_categoria) REFERENCES categorias (id_categoria),
    CONSTRAINT fk_equipamentos_marcas
        FOREIGN KEY (id_marca) REFERENCES marcas (id_marca),
    CONSTRAINT ck_equipamentos_preco CHECK (preco_dia >= 0),
    CONSTRAINT ck_equipamentos_promo CHECK (preco_promocional >= 0 AND preco_promocional < preco_dia),
    CONSTRAINT ck_equipamentos_promo_datas CHECK (promocao_fim >= promocao_inicio),
    CONSTRAINT ck_equipamentos_qtd CHECK (quantidade_total >= 0),
    INDEX idx_equipamentos_ativo_nome (ativo, nome)
);

-- Imagens ficam como arquivo (assets/imgs/...) e o banco guarda só o caminho
CREATE TABLE imagem_equipamentos (
    id_imagem      INT          AUTO_INCREMENT,
    id_equipamento INT          NOT NULL,
    caminho        VARCHAR(255) NOT NULL,
    ordem          INT          NOT NULL DEFAULT 1,

    CONSTRAINT pk_imagem_equipamentos PRIMARY KEY (id_imagem),
    CONSTRAINT uq_imagem_equipamentos_ordem UNIQUE (id_equipamento, ordem),
    CONSTRAINT fk_imagem_equipamentos_equipamentos
        FOREIGN KEY (id_equipamento) REFERENCES equipamentos (id_equipamento)
        ON DELETE CASCADE
);

-- ---------------------------------------------------------------------
-- Locações (substitui agendamentos + emprestimos)
-- Fluxo: PENDENTE -> ATIVA -> DEVOLVIDA   (ou CANCELADA)
-- "Atrasada" NÃO é um status: é derivada (ver vw_locacoes_atrasadas)
-- ---------------------------------------------------------------------
CREATE TABLE locacoes (
    id_locacao              INT           AUTO_INCREMENT,
    id_cliente              INT           NOT NULL,
    id_equipamento          INT           NOT NULL,
    quantidade              INT           NOT NULL,
    data_inicio             DATE          NOT NULL,
    data_prevista_devolucao DATE          NOT NULL,
    data_devolucao          DATE,
    preco_dia_contratado    DECIMAL(10,2) NOT NULL,  -- preço na data da locação (histórico)
    valor_total             DECIMAL(12,2) NOT NULL,
    status ENUM('PENDENTE', 'ATIVA', 'DEVOLVIDA', 'CANCELADA') NOT NULL DEFAULT 'PENDENTE',
    observacao_devolucao    VARCHAR(255),
    data_criacao            DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT pk_locacoes PRIMARY KEY (id_locacao),
    CONSTRAINT fk_locacoes_clientes
        FOREIGN KEY (id_cliente)     REFERENCES clientes (id_cliente),
    CONSTRAINT fk_locacoes_equipamentos
        FOREIGN KEY (id_equipamento) REFERENCES equipamentos (id_equipamento),
    CONSTRAINT ck_locacoes_qtd CHECK (quantidade > 0),
    CONSTRAINT ck_locacoes_prazo CHECK (data_prevista_devolucao >= data_inicio),
    CONSTRAINT ck_locacoes_devolucao CHECK (data_devolucao >= data_inicio),
    CONSTRAINT ck_locacoes_valores CHECK (preco_dia_contratado >= 0 AND valor_total >= 0),
    INDEX idx_locacoes_status_prazo (status, data_prevista_devolucao)
);

-- ---------------------------------------------------------------------
-- Manutenções (só as EM_ANDAMENTO tiram unidades do estoque)
-- ---------------------------------------------------------------------
CREATE TABLE manutencoes (
    id_manutencao  INT           AUTO_INCREMENT,
    id_equipamento INT           NOT NULL,
    quantidade     INT           NOT NULL DEFAULT 1,
    tipo           ENUM('CORRETIVA', 'PREVENTIVA') NOT NULL,
    descricao      VARCHAR(255),
    data_agendada  DATE          NOT NULL,
    data_conclusao DATE,
    custo          DECIMAL(10,2) NOT NULL DEFAULT 0,
    status ENUM('AGENDADA', 'EM_ANDAMENTO', 'CONCLUIDA', 'CANCELADA') NOT NULL DEFAULT 'AGENDADA',

    CONSTRAINT pk_manutencoes PRIMARY KEY (id_manutencao),
    CONSTRAINT fk_manutencoes_equipamentos
        FOREIGN KEY (id_equipamento) REFERENCES equipamentos (id_equipamento),
    CONSTRAINT ck_manutencoes_qtd CHECK (quantidade > 0),
    CONSTRAINT ck_manutencoes_custo CHECK (custo >= 0),
    CONSTRAINT ck_manutencoes_datas CHECK (data_conclusao >= data_agendada)
);