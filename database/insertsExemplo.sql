-- Devisate Construções - Dados de exemplo (para desenvolvimento)
-- Todos os usuários têm a senha de teste: 123456

INSERT INTO categorias (nome, descricao) VALUES
    ('Betoneiras',    'Equipamentos para mistura de concreto e argamassa'),
    ('Geradores',     'Geradores de energia para canteiros e obras'),
    ('Compactadores', 'Equipamentos para compactação de solo e pisos');

INSERT INTO marcas (nome) VALUES
    ('Menegotti'),
    ('CSM'),
    ('Motomil'),
    ('Buffalo'),
    ('Toyama');

-- Hash bcrypt de '123456', compatível com password_verify()
INSERT INTO usuarios (nome, email, senha, perfil) VALUES
    ('Administrador',            'admin@devisate.com',            '123456', 'ADMIN'),
    ('Carlos Silva',             'carlos@devisate.com',           '123456', 'GERENTE'),
    ('Construtora Alfa Ltda',    'contato@construtoraalfa.com.br','123456', 'CLIENTE'),
    ('João Pereira',             'joao.pereira@email.com',        '123456', 'CLIENTE'),
    ('Maria Oliveira',           'maria.oliveira@email.com',      '123456', 'CLIENTE'),
    ('Reforma Fácil ME',         'orcamento@reformafacil.com.br', '123456', 'CLIENTE'),
    ('Pedro Almeida Engenharia', 'pedro@almeidaeng.com.br',       '123456', 'CLIENTE'),
    ('Lucas Martins',            'lucas.martins@email.com',       '123456', 'CLIENTE');

-- CPF/CNPJ somente com dígitos
INSERT INTO clientes (id_usuario, cpf_cnpj, telefone, endereco, cidade, estado) VALUES
    (3, '12345678000190', '(11) 3456-7890',  'Av. Paulista, 1000',      'São Paulo', 'SP'),
    (4, '12345678900',    '(11) 98765-4321', 'Rua das Flores, 45',      'Guarulhos', 'SP'),
    (5, '98765432100',    '(19) 99876-5432', 'Rua XV de Novembro, 210', 'Campinas',  'SP'),
    (6, '23456789000112', '(11) 4002-8922',  'Rua Augusta, 580',        'São Paulo', 'SP'),
    (7, '34567890000123', '(13) 3222-1100',  'Av. Ana Costa, 300',      'Santos',    'SP'),
    (8, '45678912300',    '(11) 97654-3210', 'Rua Sete de Abril, 99',   'Osasco',    'SP');


-- Equipamentos (id_categoria: 1 betoneiras, 2 geradores, 3 compactadores)

INSERT INTO equipamentos
    (nome, descricao, modelo, capacidade_litros, motor, preco_dia,
     preco_promocional, promocao_inicio, promocao_fim,
     quantidade_total, id_categoria, id_marca)
VALUES
    ('Betoneira Estacionária 400L',
     'Estrutura robusta ideal para construções civis residenciais e comerciais de médio porte.',
     'BE-400', 400, 'Motor Elétrico 2.0 CV', 80.00, NULL, NULL, NULL, 4, 1, 1),
    ('Betoneira Móvel 600L',
     'Alta mobilidade com pneus pneumáticos e engate para reboque ágil em canteiros extensos.',
     'BM-600', 600, 'Motor a Diesel 5.0 CV', 150.00, NULL, NULL, NULL, 2, 1, 2),
    ('Misturador de Argamassa 150L',
     'Mistura perfeitamente seca ou úmida, ideal para acabamentos internos rápidos e gesso.',
     'MA-150', 150, 'Motor Elétrico Trifásico', 90.00, NULL, NULL, NULL, 2, 1, 3),
    ('Betoneira Industrial 1000L',
     'Produção contínua e pesada para concretagem de fundações, pisos industriais e pavimentação.',
     'BI-1000', 1000, 'Motor Diesel 10 CV', 300.00, NULL, NULL, NULL, 1, 1, 1),
    ('Mini Betoneira 150L',
     'Compacta, leve e de fácil transporte. Ideal para pequenas reformas ou locais confinados.',
     'MB-150', 150, 'Motor Monofásico 127/220V', 50.00, 40.00, '2026-10-01', '2026-10-31', 3, 1, 4),
    ('Betoneira com Carregador 600L',
     'Sistema de carregamento automático por caçamba hidráulica integrada que otimiza o ciclo.',
     'BC-600', 600, 'Motor Elétrico 4.0 CV', 180.00, NULL, NULL, NULL, 1, 1, 2),
    ('Gerador a Diesel 5 kVA',
     'Fornece energia para ferramentas e iluminação em canteiros sem rede elétrica.',
     'GD-5000', NULL, 'Motor Diesel 4 tempos', 120.00, NULL, NULL, NULL, 2, 2, 4),
    ('Compactador de Solo Tipo Sapo',
     'Compactação de valas, bases e pequenas áreas com alto impacto e fácil manuseio.',
     'CS-80', NULL, 'Motor a Gasolina 4 tempos 5.5 CV', 95.00, NULL, NULL, NULL, 3, 3, 5);


-- Locações (valor_total = quantidade x preço da diária x dias do período)
-- Cobrem: devolvida, atrasada, 100% do estoque locado, pendente, cancelada, promoção

INSERT INTO locacoes
    (id_cliente, id_equipamento, quantidade, data_inicio, data_prevista_devolucao,
     data_devolucao, preco_dia_contratado, valor_total, status, observacao_devolucao)
VALUES
    (1, 2, 1, '2026-09-01', '2026-09-05', '2026-09-04',  150.00,  600.00, 'DEVOLVIDA', 'Devolvida em bom estado'),
    (2, 1, 1, '2026-09-08', '2026-09-12', NULL,           80.00,  320.00, 'ATIVA',     NULL),
    (3, 4, 1, '2026-10-05', '2026-10-15', NULL,          300.00, 3000.00, 'ATIVA',     NULL),
    (4, 1, 2, '2026-10-10', '2026-10-13', NULL,           80.00,  480.00, 'PENDENTE',  NULL),
    (5, 7, 1, '2026-09-20', '2026-09-22', '2026-09-22',  120.00,  240.00, 'DEVOLVIDA', NULL),
    (6, 5, 1, '2026-09-25', '2026-09-27', NULL,           50.00,  100.00, 'CANCELADA', NULL),
    (6, 5, 1, '2026-10-06', '2026-10-09', NULL,           40.00,  120.00, 'ATIVA',     NULL);


-- Manutenções

INSERT INTO manutencoes
    (id_equipamento, quantidade, tipo, descricao, data_agendada, data_conclusao, custo, status)
VALUES
    (5, 1, 'CORRETIVA',  'Troca de mancais e correia', '2026-09-05', '2026-09-06', 180.00, 'CONCLUIDA'),
    (5, 1, 'PREVENTIVA', 'Revisão programada',         '2026-10-01', NULL,           0.00, 'EM_ANDAMENTO'),
    (8, 1, 'PREVENTIVA', 'Revisão de rotina',          '2026-10-20', NULL,           0.00, 'AGENDADA');

