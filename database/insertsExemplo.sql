-- Dados de exemplo para o banco de dados de locação
-- Senha de todos os usuários: 123456
-- as senhas ja estao com o HASH aplicado


START TRANSACTION;

INSERT INTO usuarios (nome, email, senha, perfil, ativo) VALUES
('Administrador', 'admin@gmail.com', '$2y$10$bgSJHYbcT7lrEOoB/ywFSenJXzL.uwLwab6HIfoc8UfbK3lC1pNi2', 'ADMIN', 1),
('Gerente de Locação', 'gerente1@gmail.com', '$2y$10$bgSJHYbcT7lrEOoB/ywFSenJXzL.uwLwab6HIfoc8UfbK3lC1pNi2', 'GERENTE', 1),
('Carlos Henrique', 'cliente1@gmail.com', '$2y$10$bgSJHYbcT7lrEOoB/ywFSenJXzL.uwLwab6HIfoc8UfbK3lC1pNi2', 'CLIENTE', 1),
('Mariana Oliveira', 'cliente2@gmail.com', '$2y$10$bgSJHYbcT7lrEOoB/ywFSenJXzL.uwLwab6HIfoc8UfbK3lC1pNi2', 'CLIENTE', 1)
ON DUPLICATE KEY UPDATE
    nome = VALUES(nome),
    senha = VALUES(senha),
    perfil = VALUES(perfil),
    ativo = VALUES(ativo);

INSERT INTO clientes (id_usuario, cpf_cnpj, telefone, cep, endereco, cidade, estado, data_cadastro)
SELECT id_usuario, '12345678901', '(14) 99911-2233', '17500000', 'Rua das Acácias, 120', 'Marília', 'SP', '2026-10-10'
FROM usuarios WHERE email = 'cliente1@gmail.com'
ON DUPLICATE KEY UPDATE
    cpf_cnpj = VALUES(cpf_cnpj),
    telefone = VALUES(telefone),
    cep = VALUES(cep),
    endereco = VALUES(endereco),
    cidade = VALUES(cidade),
    estado = VALUES(estado);

INSERT INTO clientes (id_usuario, cpf_cnpj, telefone, cep, endereco, cidade, estado, data_cadastro)
SELECT id_usuario, '98765432100', '(14) 99922-3344', '17501000', 'Avenida Brasil, 450', 'Marília', 'SP', '2026-10-15'
FROM usuarios WHERE email = 'cliente2@gmail.com'
ON DUPLICATE KEY UPDATE
    cpf_cnpj = VALUES(cpf_cnpj),
    telefone = VALUES(telefone),
    cep = VALUES(cep),
    endereco = VALUES(endereco),
    cidade = VALUES(cidade),
    estado = VALUES(estado);

-- Dados cadastrais dos usuários com perfil administrativo
-- O schema não possui uma coluna separada para número; ele fica no campo endereco.

INSERT INTO clientes (id_usuario, cpf_cnpj, telefone, cep, endereco, cidade, estado, data_cadastro)
SELECT id_usuario, '11122233344', '(14) 99933-4455', '17502000', 'Rua das Palmeiras, 250', 'Marília', 'SP', '2026-10-01'
FROM usuarios WHERE email = 'admin@gmail.com'
ON DUPLICATE KEY UPDATE
    cpf_cnpj = VALUES(cpf_cnpj),
    telefone = VALUES(telefone),
    cep = VALUES(cep),
    endereco = VALUES(endereco),
    cidade = VALUES(cidade),
    estado = VALUES(estado);

INSERT INTO clientes (id_usuario, cpf_cnpj, telefone, cep, endereco, cidade, estado, data_cadastro)
SELECT id_usuario, '22233344455', '(14) 99944-5566', '17503000', 'Avenida das Flores, 380', 'Marília', 'SP', '2026-10-05'
FROM usuarios WHERE email = 'gerente1@gmail.com'
ON DUPLICATE KEY UPDATE
    cpf_cnpj = VALUES(cpf_cnpj),
    telefone = VALUES(telefone),
    cep = VALUES(cep),
    endereco = VALUES(endereco),
    cidade = VALUES(cidade),
    estado = VALUES(estado);

INSERT INTO categorias (nome, descricao) VALUES
('Betoneiras', 'Equipamentos para mistura de concreto e argamassa'),
('Compactadores', 'Equipamentos para compactação de solo'),
('Geradores', 'Equipamentos para geração de energia'),
('Cortadoras', 'Equipamentos para corte de pisos e concreto'),
('Andaimes', 'Estruturas para trabalhos em altura')
ON DUPLICATE KEY UPDATE descricao = VALUES(descricao);

INSERT INTO marcas (nome) VALUES
('Menegotti'),
('CSM'),
('Motomil'),
('Buffalo'),
('Toyama')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);

INSERT INTO equipamentos
(nome, descricao, modelo, capacidade_litros, motor, preco_dia, quantidade_disponivel, quantidade_total, ativo, id_categoria, id_marca)
SELECT 'Betoneira 400L', 'Betoneira de alta capacidade para obras de médio porte.', 'MAX 400L', 400, 'Monofásico 2 CV', 45.00, 5, 5, 1, c.id_categoria, m.id_marca
FROM categorias c JOIN marcas m ON m.nome = 'Menegotti'
WHERE c.nome = 'Betoneiras'
AND NOT EXISTS (SELECT 1 FROM equipamentos WHERE nome = 'Betoneira 400L');

INSERT INTO equipamentos
(nome, descricao, modelo, capacidade_litros, motor, preco_dia, quantidade_disponivel, quantidade_total, ativo, id_categoria, id_marca)
SELECT 'Betoneira 250L', 'Modelo compacto para pequenas obras e reformas.', 'MAX 250L', 250, 'Monofásico 1 CV', 35.00, 4, 4, 1, c.id_categoria, m.id_marca
FROM categorias c JOIN marcas m ON m.nome = 'CSM'
WHERE c.nome = 'Betoneiras'
AND NOT EXISTS (SELECT 1 FROM equipamentos WHERE nome = 'Betoneira 250L');

INSERT INTO equipamentos
(nome, descricao, modelo, capacidade_litros, motor, preco_dia, quantidade_disponivel, quantidade_total, ativo, id_categoria, id_marca)
SELECT 'Compactador de Solo', 'Compactador tipo sapo para preparação de terrenos.', 'CS 60', NULL, 'Gasolina 4 tempos', 90.00, 3, 4, 1, c.id_categoria, m.id_marca
FROM categorias c JOIN marcas m ON m.nome = 'Toyama'
WHERE c.nome = 'Compactadores'
AND NOT EXISTS (SELECT 1 FROM equipamentos WHERE nome = 'Compactador de Solo');

INSERT INTO equipamentos
(nome, descricao, modelo, capacidade_litros, motor, preco_dia, quantidade_disponivel, quantidade_total, ativo, id_categoria, id_marca)
SELECT 'Placa Vibratória', 'Placa vibratória indicada para compactação de pisos e solos.', 'PV 90', NULL, 'Gasolina 5,5 HP', 110.00, 2, 3, 1, c.id_categoria, m.id_marca
FROM categorias c JOIN marcas m ON m.nome = 'Buffalo'
WHERE c.nome = 'Compactadores'
AND NOT EXISTS (SELECT 1 FROM equipamentos WHERE nome = 'Placa Vibratória');

INSERT INTO equipamentos
(nome, descricao, modelo, capacidade_litros, motor, preco_dia, quantidade_disponivel, quantidade_total, ativo, id_categoria, id_marca)
SELECT 'Gerador 3 kVA', 'Gerador portátil para alimentação de ferramentas e iluminação.', 'TG 3500', NULL, 'Gasolina 4 tempos', 85.00, 3, 3, 1, c.id_categoria, m.id_marca
FROM categorias c JOIN marcas m ON m.nome = 'Toyama'
WHERE c.nome = 'Geradores'
AND NOT EXISTS (SELECT 1 FROM equipamentos WHERE nome = 'Gerador 3 kVA');

INSERT INTO equipamentos
(nome, descricao, modelo, capacidade_litros, motor, preco_dia, quantidade_disponivel, quantidade_total, ativo, id_categoria, id_marca)
SELECT 'Gerador 7 kVA', 'Gerador de maior potência para equipamentos de obra.', 'BD 8000', NULL, 'Diesel', 160.00, 2, 2, 1, c.id_categoria, m.id_marca
FROM categorias c JOIN marcas m ON m.nome = 'Buffalo'
WHERE c.nome = 'Geradores'
AND NOT EXISTS (SELECT 1 FROM equipamentos WHERE nome = 'Gerador 7 kVA');

INSERT INTO equipamentos
(nome, descricao, modelo, capacidade_litros, motor, preco_dia, quantidade_disponivel, quantidade_total, ativo, id_categoria, id_marca)
SELECT 'Cortadora de Piso', 'Cortadora para serviços em concreto e pavimentação.', 'CP 350', NULL, 'Elétrico', 125.00, 2, 2, 1, c.id_categoria, m.id_marca
FROM categorias c JOIN marcas m ON m.nome = 'CSM'
WHERE c.nome = 'Cortadoras'
AND NOT EXISTS (SELECT 1 FROM equipamentos WHERE nome = 'Cortadora de Piso');

INSERT INTO equipamentos
(nome, descricao, modelo, capacidade_litros, motor, preco_dia, quantidade_disponivel, quantidade_total, ativo, id_categoria, id_marca)
SELECT 'Andaime Tubular', 'Módulo tubular metálico para montagem de estruturas temporárias.', 'AT 1,5M', NULL, NULL, 18.00, 12, 12, 1, c.id_categoria, m.id_marca
FROM categorias c JOIN marcas m ON m.nome = 'Menegotti'
WHERE c.nome = 'Andaimes'
AND NOT EXISTS (SELECT 1 FROM equipamentos WHERE nome = 'Andaime Tubular');

INSERT INTO equipamentos
(nome, descricao, modelo, capacidade_litros, motor, preco_dia, quantidade_disponivel, quantidade_total, ativo, id_categoria, id_marca)
SELECT 'Escora Metálica', 'Escora regulável para sustentação de estruturas durante a obra.', 'EM 3M', NULL, NULL, 12.00, 20, 20, 1, c.id_categoria, m.id_marca
FROM categorias c JOIN marcas m ON m.nome = 'CSM'
WHERE c.nome = 'Andaimes'
AND NOT EXISTS (SELECT 1 FROM equipamentos WHERE nome = 'Escora Metálica');

INSERT INTO equipamentos
(nome, descricao, modelo, capacidade_litros, motor, preco_dia, quantidade_disponivel, quantidade_total, ativo, id_categoria, id_marca)
SELECT 'Misturador de Argamassa', 'Misturador elétrico para preparo de argamassa e materiais similares.', 'MA 1400', NULL, 'Elétrico 1400 W', 40.00, 3, 3, 1, c.id_categoria, m.id_marca
FROM categorias c JOIN marcas m ON m.nome = 'Motomil'
WHERE c.nome = 'Betoneiras'
AND NOT EXISTS (SELECT 1 FROM equipamentos WHERE nome = 'Misturador de Argamassa');

INSERT INTO imagem_equipamentos (id_equipamento, caminho, ordem)
SELECT id_equipamento, CONCAT('assets/imgs/equipamentos/', 'betoneira-400l.jpg'), 1
FROM equipamentos e
WHERE e.nome = 'Betoneira 400L'
AND NOT EXISTS (SELECT 1 FROM imagem_equipamentos i WHERE i.id_equipamento = e.id_equipamento AND i.ordem = 1);

INSERT INTO imagem_equipamentos (id_equipamento, caminho, ordem)
SELECT id_equipamento, CONCAT('assets/imgs/equipamentos/', 'compactador-solo.jpg'), 1
FROM equipamentos e
WHERE e.nome = 'Compactador de Solo'
AND NOT EXISTS (SELECT 1 FROM imagem_equipamentos i WHERE i.id_equipamento = e.id_equipamento AND i.ordem = 1);

INSERT INTO imagem_equipamentos (id_equipamento, caminho, ordem)
SELECT id_equipamento, CONCAT('assets/imgs/equipamentos/', 'gerador-3kva.jpg'), 1
FROM equipamentos e
WHERE e.nome = 'Gerador 3 kVA'
AND NOT EXISTS (SELECT 1 FROM imagem_equipamentos i WHERE i.id_equipamento = e.id_equipamento AND i.ordem = 1);

INSERT INTO promocoes (id_equipamento, preco_promocional, data_inicio, data_fim, ativo)
SELECT id_equipamento, 39.90, '2026-12-01', '2027-01-31', 1
FROM equipamentos e
WHERE e.nome = 'Betoneira 400L'
AND NOT EXISTS (
    SELECT 1 FROM promocoes p
    WHERE p.id_equipamento = e.id_equipamento
      AND p.data_inicio = '2026-12-01'
      AND p.data_fim = '2027-01-31'
);

INSERT INTO promocoes (id_equipamento, preco_promocional, data_inicio, data_fim, ativo)
SELECT id_equipamento, 75.00, '2026-12-01', '2027-01-31', 1
FROM equipamentos e
WHERE e.nome = 'Compactador de Solo'
AND NOT EXISTS (
    SELECT 1 FROM promocoes p
    WHERE p.id_equipamento = e.id_equipamento
      AND p.data_inicio = '2026-12-01'
      AND p.data_fim = '2027-01-31'
);

INSERT INTO manutencoes (id_equipamento, quantidade, tipo, descricao, data_agendada, data_conclusao, custo, status)
SELECT id_equipamento, 1, 'PREVENTIVA', 'Revisão periódica do motor e verificação geral.', '2026-12-05', NULL, 180.00, 'EM_ANDAMENTO'
FROM equipamentos
WHERE nome = 'Compactador de Solo'
AND NOT EXISTS (
    SELECT 1 FROM manutencoes
    WHERE id_equipamento = equipamentos.id_equipamento
      AND descricao = 'Revisão periódica do motor e verificação geral.'
);

INSERT INTO manutencoes (id_equipamento, quantidade, tipo, descricao, data_agendada, data_conclusao, custo, status)
SELECT id_equipamento, 1, 'CORRETIVA', 'Substituição de componente elétrico.', '2026-11-20', '2026-11-22', 95.00, 'CONCLUIDA'
FROM equipamentos
WHERE nome = 'Gerador 7 kVA'
AND NOT EXISTS (
    SELECT 1 FROM manutencoes
    WHERE id_equipamento = equipamentos.id_equipamento
      AND descricao = 'Substituição de componente elétrico.'
);

INSERT INTO locacoes
(id_usuario, id_equipamento, quantidade, data_inicio, data_prevista_devolucao, data_devolucao, preco_dia_contratado, valor_total, local_obra, observacao, status)
SELECT u.id_usuario, e.id_equipamento, 1, '2026-11-20', '2026-12-01', NULL, 90.00, 990.00, 'Obra residencial - Jardim América, Marília/SP', 'Locação de demonstração com prazo vencido.', 'ATIVA'
FROM usuarios u
JOIN equipamentos e ON e.nome = 'Compactador de Solo'
WHERE u.email = 'cliente1@gmail.com'
AND NOT EXISTS (
    SELECT 1 FROM locacoes l
    WHERE l.id_usuario = u.id_usuario
      AND l.id_equipamento = e.id_equipamento
      AND l.data_inicio = '2026-11-20'
);

INSERT INTO locacoes
(id_usuario, id_equipamento, quantidade, data_inicio, data_prevista_devolucao, data_devolucao, preco_dia_contratado, valor_total, local_obra, observacao, status)
SELECT u.id_usuario, e.id_equipamento, 1, '2026-12-06', '2026-12-13', NULL, 45.00, 315.00, 'Reforma comercial - Centro, Marília/SP', 'Locação ativa para demonstração.', 'ATIVA'
FROM usuarios u
JOIN equipamentos e ON e.nome = 'Betoneira 400L'
WHERE u.email = 'cliente2@gmail.com'
AND NOT EXISTS (
    SELECT 1 FROM locacoes l
    WHERE l.id_usuario = u.id_usuario
      AND l.id_equipamento = e.id_equipamento
      AND l.data_inicio = '2026-12-06'
);

INSERT INTO locacoes
(id_usuario, id_equipamento, quantidade, data_inicio, data_prevista_devolucao, data_devolucao, preco_dia_contratado, valor_total, local_obra, observacao, status)
SELECT u.id_usuario, e.id_equipamento, 1, '2026-11-10', '2026-11-15', '2026-11-15', 85.00, 425.00, 'Obra comercial - Fragata, Marília/SP', 'Locação finalizada.', 'DEVOLVIDA'
FROM usuarios u
JOIN equipamentos e ON e.nome = 'Gerador 3 kVA'
WHERE u.email = 'cliente1@gmail.com'
AND NOT EXISTS (
    SELECT 1 FROM locacoes l
    WHERE l.id_usuario = u.id_usuario
      AND l.id_equipamento = e.id_equipamento
      AND l.data_inicio = '2026-11-10'
);

INSERT INTO locacoes
(id_usuario, id_equipamento, quantidade, data_inicio, data_prevista_devolucao, data_devolucao, preco_dia_contratado, valor_total, local_obra, observacao, status)
SELECT u.id_usuario, e.id_equipamento, 2, '2026-12-10', '2026-12-17', NULL, 18.00, 252.00, 'Construção residencial - Jardim Universitário, Marília/SP', 'Solicitação aguardando aprovação.', 'PENDENTE'
FROM usuarios u
JOIN equipamentos e ON e.nome = 'Andaime Tubular'
WHERE u.email = 'cliente2@gmail.com'
AND NOT EXISTS (
    SELECT 1 FROM locacoes l
    WHERE l.id_usuario = u.id_usuario
      AND l.id_equipamento = e.id_equipamento
      AND l.data_inicio = '2026-12-10'
);

COMMIT;
