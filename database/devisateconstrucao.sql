-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: teste_local
-- ------------------------------------------------------
-- Server version	8.4.3

-- RODE ESSE ARQUIVO EM UM EDITOR DE SQL (eu uso o WORKBENCH)

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `categorias`
--

DROP TABLE IF EXISTS `categorias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorias` (
  `id_categoria` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_categoria`),
  UNIQUE KEY `uq_categorias_nome` (`nome`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `clientes`
--

DROP TABLE IF EXISTS `clientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `clientes` (
  `id_cliente` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `cpf_cnpj` varchar(14) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `cep` char(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `endereco` varchar(200) DEFAULT NULL,
  `cidade` varchar(80) DEFAULT NULL,
  `estado` char(2) DEFAULT NULL,
  `data_cadastro` date NOT NULL DEFAULT '2026-01-01',
  PRIMARY KEY (`id_cliente`),
  UNIQUE KEY `uq_clientes_usuario` (`id_usuario`),
  UNIQUE KEY `uq_clientes_cpf_cnpj` (`cpf_cnpj`),
  CONSTRAINT `fk_clientes_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `equipamentos`
--

DROP TABLE IF EXISTS `equipamentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `equipamentos` (
  `id_equipamento` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(150) NOT NULL,
  `descricao` text,
  `modelo` varchar(100) DEFAULT NULL,
  `capacidade_litros` int DEFAULT NULL,
  `motor` varchar(100) DEFAULT NULL,
  `preco_dia` decimal(10,2) NOT NULL,
  `quantidade_disponivel` int NOT NULL DEFAULT '0',
  `quantidade_total` int NOT NULL DEFAULT '0',
  `ativo` tinyint(1) NOT NULL DEFAULT '1',
  `id_categoria` int NOT NULL,
  `id_marca` int NOT NULL,
  PRIMARY KEY (`id_equipamento`),
  KEY `fk_equipamentos_categorias` (`id_categoria`),
  KEY `fk_equipamentos_marcas` (`id_marca`),
  CONSTRAINT `fk_equipamentos_categorias` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`),
  CONSTRAINT `fk_equipamentos_marcas` FOREIGN KEY (`id_marca`) REFERENCES `marcas` (`id_marca`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `imagem_equipamentos`
--

DROP TABLE IF EXISTS `imagem_equipamentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `imagem_equipamentos` (
  `id_imagem` int NOT NULL AUTO_INCREMENT,
  `id_equipamento` int NOT NULL,
  `caminho` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ordem` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_imagem`),
  UNIQUE KEY `uq_imagem_equipamentos_ordem` (`id_equipamento`,`ordem`),
  CONSTRAINT `fk_imagem_equipamentos_equipamentos` FOREIGN KEY (`id_equipamento`) REFERENCES `equipamentos` (`id_equipamento`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `locacoes`
--

DROP TABLE IF EXISTS `locacoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `locacoes` (
  `id_locacao` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `id_equipamento` int NOT NULL,
  `quantidade` int NOT NULL,
  `data_inicio` date NOT NULL,
  `data_prevista_devolucao` date NOT NULL,
  `data_devolucao` date DEFAULT NULL,
  `preco_dia_contratado` decimal(10,2) NOT NULL,
  `valor_total` decimal(12,2) NOT NULL,
  `local_obra` varchar(255) NOT NULL,
  `observacao` varchar(255) DEFAULT NULL,
  `status` enum('PENDENTE','ATIVA','DEVOLVIDA','CANCELADA') NOT NULL DEFAULT 'PENDENTE',
  `data_criacao` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_locacao`),
  KEY `fk_locacoes_equipamentos` (`id_equipamento`),
  KEY `fk_locacoes_usuarios` (`id_usuario`),
  CONSTRAINT `fk_locacoes_equipamentos` FOREIGN KEY (`id_equipamento`) REFERENCES `equipamentos` (`id_equipamento`),
  CONSTRAINT `fk_locacoes_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `manutencoes`
--

DROP TABLE IF EXISTS `manutencoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `manutencoes` (
  `id_manutencao` int NOT NULL AUTO_INCREMENT,
  `id_equipamento` int NOT NULL,
  `quantidade` int NOT NULL DEFAULT '1',
  `tipo` enum('CORRETIVA','PREVENTIVA') NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `data_agendada` date NOT NULL,
  `data_conclusao` date DEFAULT NULL,
  `custo` decimal(10,2) NOT NULL DEFAULT '0.00',
  `status` enum('AGENDADA','EM_ANDAMENTO','CONCLUIDA','CANCELADA') NOT NULL DEFAULT 'AGENDADA',
  PRIMARY KEY (`id_manutencao`),
  KEY `fk_manutencoes_equipamentos` (`id_equipamento`),
  CONSTRAINT `fk_manutencoes_equipamentos` FOREIGN KEY (`id_equipamento`) REFERENCES `equipamentos` (`id_equipamento`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `marcas`
--

DROP TABLE IF EXISTS `marcas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `marcas` (
  `id_marca` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_marca`),
  UNIQUE KEY `uq_marcas_nome` (`nome`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `promocoes`
--

DROP TABLE IF EXISTS `promocoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promocoes` (
  `id_promocao` int NOT NULL AUTO_INCREMENT,
  `id_equipamento` int NOT NULL,
  `preco_promocional` decimal(10,2) NOT NULL,
  `data_inicio` date NOT NULL,
  `data_fim` date NOT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_promocao`),
  KEY `fk_promocoes_equipamentos` (`id_equipamento`),
  CONSTRAINT `fk_promocoes_equipamentos` FOREIGN KEY (`id_equipamento`) REFERENCES `equipamentos` (`id_equipamento`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id_usuario` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `perfil` enum('SUPER-ADMIN','ADMIN','GERENTE','CLIENTE') NOT NULL DEFAULT 'CLIENTE',
  `ativo` tinyint(1) NOT NULL DEFAULT '1',
  `data_criacao` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `data_atualizacao` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `uq_usuarios_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Temporary view structure for view `vw_equipamentos_admin`
--

DROP TABLE IF EXISTS `vw_equipamentos_admin`;
/*!50001 DROP VIEW IF EXISTS `vw_equipamentos_admin`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vw_equipamentos_admin` AS SELECT 
 1 AS `id_equipamento`,
 1 AS `nome`,
 1 AS `modelo`,
 1 AS `preco`,
 1 AS `preco_promocao`,
 1 AS `total`,
 1 AS `disponivel`,
 1 AS `ativo`,
 1 AS `id_categoria`,
 1 AS `categoria`,
 1 AS `id_marca`,
 1 AS `marca`,
 1 AS `imagem`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `vw_estoque_disponivel`
--

DROP TABLE IF EXISTS `vw_estoque_disponivel`;
/*!50001 DROP VIEW IF EXISTS `vw_estoque_disponivel`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vw_estoque_disponivel` AS SELECT 
 1 AS `id_equipamento`,
 1 AS `nome`,
 1 AS `quantidade_total`,
 1 AS `quantidade_locada`,
 1 AS `quantidade_em_manutencao`,
 1 AS `quantidade_disponivel`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `vw_locacoes_atrasadas`
--

DROP TABLE IF EXISTS `vw_locacoes_atrasadas`;
/*!50001 DROP VIEW IF EXISTS `vw_locacoes_atrasadas`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vw_locacoes_atrasadas` AS SELECT 
 1 AS `id_locacao`,
 1 AS `id_cliente`,
 1 AS `cliente`,
 1 AS `id_equipamento`,
 1 AS `equipamento`,
 1 AS `quantidade`,
 1 AS `data_inicio`,
 1 AS `data_prevista_devolucao`,
 1 AS `dias_atraso`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `vw_mostrar_clientes`
--

DROP TABLE IF EXISTS `vw_mostrar_clientes`;
/*!50001 DROP VIEW IF EXISTS `vw_mostrar_clientes`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vw_mostrar_clientes` AS SELECT 
 1 AS `id_usuario`,
 1 AS `nome`,
 1 AS `email`,
 1 AS `perfil`,
 1 AS `ativo`,
 1 AS `documento`,
 1 AS `telefone`,
 1 AS `cidade`,
 1 AS `estado`,
 1 AS `total_ativos`,
 1 AS `total_gerentes`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `vw_mostrar_equipamentos`
--

DROP TABLE IF EXISTS `vw_mostrar_equipamentos`;
/*!50001 DROP VIEW IF EXISTS `vw_mostrar_equipamentos`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vw_mostrar_equipamentos` AS SELECT 
 1 AS `id_equipamento`,
 1 AS `nome`,
 1 AS `descricao`,
 1 AS `modelo`,
 1 AS `motor`,
 1 AS `preco_dia`,
 1 AS `preco_promocao`,
 1 AS `total`,
 1 AS `disponivel`,
 1 AS `ativo`,
 1 AS `id_categoria`,
 1 AS `categoria`,
 1 AS `id_marca`,
 1 AS `marca`,
 1 AS `imagem`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `vw_pegar_dados_cliente`
--

DROP TABLE IF EXISTS `vw_pegar_dados_cliente`;
/*!50001 DROP VIEW IF EXISTS `vw_pegar_dados_cliente`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vw_pegar_dados_cliente` AS SELECT 
 1 AS `id_cliente`,
 1 AS `id_usuario`,
 1 AS `nome`,
 1 AS `email`,
 1 AS `perfil`,
 1 AS `ativo`,
 1 AS `cpf_cnpj`,
 1 AS `telefone`,
 1 AS `cep`,
 1 AS `endereco`,
 1 AS `cidade`,
 1 AS `estado`,
 1 AS `data_cadastro`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `vw_promocoes_ativas`
--

DROP TABLE IF EXISTS `vw_promocoes_ativas`;
/*!50001 DROP VIEW IF EXISTS `vw_promocoes_ativas`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vw_promocoes_ativas` AS SELECT 
 1 AS `id_equipamento`,
 1 AS `preco_promocao`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `vw_promocoes_cards`
--

DROP TABLE IF EXISTS `vw_promocoes_cards`;
/*!50001 DROP VIEW IF EXISTS `vw_promocoes_cards`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vw_promocoes_cards` AS SELECT 
 1 AS `id_promocao`,
 1 AS `id_equipamento`,
 1 AS `nome`,
 1 AS `preco_dia`,
 1 AS `preco_promocional`,
 1 AS `data_inicio`,
 1 AS `data_fim`,
 1 AS `ativo`*/;
SET character_set_client = @saved_cs_client;

--
-- Final view structure for view `vw_equipamentos_admin`
--

/*!50001 DROP VIEW IF EXISTS `vw_equipamentos_admin`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 SQL SECURITY DEFINER */
/*!50001 VIEW `vw_equipamentos_admin` AS select `e`.`id_equipamento` AS `id_equipamento`,`e`.`nome` AS `nome`,`e`.`modelo` AS `modelo`,`e`.`preco_dia` AS `preco`,`p`.`preco_promocao` AS `preco_promocao`,`e`.`quantidade_total` AS `total`,`e`.`quantidade_disponivel` AS `disponivel`,`e`.`ativo` AS `ativo`,`c`.`id_categoria` AS `id_categoria`,`c`.`nome` AS `categoria`,`m`.`id_marca` AS `id_marca`,`m`.`nome` AS `marca`,`ie`.`caminho` AS `imagem` from ((((`equipamentos` `e` join `categorias` `c` on((`c`.`id_categoria` = `e`.`id_categoria`))) join `marcas` `m` on((`m`.`id_marca` = `e`.`id_marca`))) left join `vw_promocoes_ativas` `p` on((`p`.`id_equipamento` = `e`.`id_equipamento`))) left join `imagem_equipamentos` `ie` on(((`ie`.`id_equipamento` = `e`.`id_equipamento`) and (`ie`.`ordem` = 1)))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vw_estoque_disponivel`
--

/*!50001 DROP VIEW IF EXISTS `vw_estoque_disponivel`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 SQL SECURITY DEFINER */
/*!50001 VIEW `vw_estoque_disponivel` AS select `e`.`id_equipamento` AS `id_equipamento`,`e`.`nome` AS `nome`,`e`.`quantidade_total` AS `quantidade_total`,coalesce(`loc`.`qtd_locada`,0) AS `quantidade_locada`,coalesce(`man`.`qtd_manutencao`,0) AS `quantidade_em_manutencao`,((`e`.`quantidade_total` - coalesce(`loc`.`qtd_locada`,0)) - coalesce(`man`.`qtd_manutencao`,0)) AS `quantidade_disponivel` from ((`equipamentos` `e` left join (select `locacoes`.`id_equipamento` AS `id_equipamento`,sum(`locacoes`.`quantidade`) AS `qtd_locada` from `locacoes` where (`locacoes`.`status` = 'ATIVA') group by `locacoes`.`id_equipamento`) `loc` on((`loc`.`id_equipamento` = `e`.`id_equipamento`))) left join (select `manutencoes`.`id_equipamento` AS `id_equipamento`,sum(`manutencoes`.`quantidade`) AS `qtd_manutencao` from `manutencoes` where (`manutencoes`.`status` = 'EM_ANDAMENTO') group by `manutencoes`.`id_equipamento`) `man` on((`man`.`id_equipamento` = `e`.`id_equipamento`))) where (`e`.`ativo` = 1) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vw_locacoes_atrasadas`
--

/*!50001 DROP VIEW IF EXISTS `vw_locacoes_atrasadas`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 SQL SECURITY DEFINER */
/*!50001 VIEW `vw_locacoes_atrasadas` AS select `l`.`id_locacao` AS `id_locacao`,`c`.`id_cliente` AS `id_cliente`,`u`.`nome` AS `cliente`,`e`.`id_equipamento` AS `id_equipamento`,`e`.`nome` AS `equipamento`,`l`.`quantidade` AS `quantidade`,`l`.`data_inicio` AS `data_inicio`,`l`.`data_prevista_devolucao` AS `data_prevista_devolucao`,(to_days(curdate()) - to_days(`l`.`data_prevista_devolucao`)) AS `dias_atraso` from (((`locacoes` `l` join `clientes` `c` on((`c`.`id_usuario` = `l`.`id_usuario`))) join `usuarios` `u` on((`u`.`id_usuario` = `c`.`id_usuario`))) join `equipamentos` `e` on((`e`.`id_equipamento` = `l`.`id_equipamento`))) where ((`l`.`status` = 'ATIVA') and (`l`.`data_prevista_devolucao` < curdate())) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vw_mostrar_clientes`
--

/*!50001 DROP VIEW IF EXISTS `vw_mostrar_clientes`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 SQL SECURITY DEFINER */
/*!50001 VIEW `vw_mostrar_clientes` AS select `u`.`id_usuario` AS `id_usuario`,`u`.`nome` AS `nome`,`u`.`email` AS `email`,`u`.`perfil` AS `perfil`,`u`.`ativo` AS `ativo`,`c`.`cpf_cnpj` AS `documento`,`c`.`telefone` AS `telefone`,`c`.`cidade` AS `cidade`,`c`.`estado` AS `estado`,(select count(0) AS `total_ativo` from `usuarios` where (`usuarios`.`ativo` = 1)) AS `total_ativos`,(select count(0) AS `total_ativo` from `usuarios` where (`usuarios`.`perfil` = 'GERENTE')) AS `total_gerentes` from (`usuarios` `u` left join `clientes` `c` on((`u`.`id_usuario` = `c`.`id_usuario`))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vw_mostrar_equipamentos`
--

/*!50001 DROP VIEW IF EXISTS `vw_mostrar_equipamentos`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 SQL SECURITY DEFINER */
/*!50001 VIEW `vw_mostrar_equipamentos` AS select `e`.`id_equipamento` AS `id_equipamento`,`e`.`nome` AS `nome`,`e`.`descricao` AS `descricao`,`e`.`modelo` AS `modelo`,`e`.`motor` AS `motor`,`e`.`preco_dia` AS `preco_dia`,`p`.`preco_promocao` AS `preco_promocao`,`e`.`quantidade_total` AS `total`,`e`.`quantidade_disponivel` AS `disponivel`,`e`.`ativo` AS `ativo`,`e`.`id_categoria` AS `id_categoria`,`c`.`nome` AS `categoria`,`e`.`id_marca` AS `id_marca`,`m`.`nome` AS `marca`,`ie`.`caminho` AS `imagem` from ((((`equipamentos` `e` join `categorias` `c` on((`c`.`id_categoria` = `e`.`id_categoria`))) join `marcas` `m` on((`m`.`id_marca` = `e`.`id_marca`))) left join `vw_promocoes_ativas` `p` on((`p`.`id_equipamento` = `e`.`id_equipamento`))) left join `imagem_equipamentos` `ie` on((`ie`.`id_equipamento` = `e`.`id_equipamento`))) where ((`e`.`ativo` = 1) and ((`ie`.`ordem` is null) or (`ie`.`ordem` = 1))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vw_pegar_dados_cliente`
--

/*!50001 DROP VIEW IF EXISTS `vw_pegar_dados_cliente`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 SQL SECURITY DEFINER */
/*!50001 VIEW `vw_pegar_dados_cliente` AS select `c`.`id_cliente` AS `id_cliente`,`u`.`id_usuario` AS `id_usuario`,`u`.`nome` AS `nome`,`u`.`email` AS `email`,`u`.`perfil` AS `perfil`,`u`.`ativo` AS `ativo`,`c`.`cpf_cnpj` AS `cpf_cnpj`,`c`.`telefone` AS `telefone`,`c`.`cep` AS `cep`,`c`.`endereco` AS `endereco`,`c`.`cidade` AS `cidade`,`c`.`estado` AS `estado`,`c`.`data_cadastro` AS `data_cadastro` from (`clientes` `c` join `usuarios` `u` on((`u`.`id_usuario` = `c`.`id_usuario`))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vw_promocoes_ativas`
--

/*!50001 DROP VIEW IF EXISTS `vw_promocoes_ativas`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 SQL SECURITY DEFINER */
/*!50001 VIEW `vw_promocoes_ativas` AS select `promocoes`.`id_equipamento` AS `id_equipamento`,`promocoes`.`preco_promocional` AS `preco_promocao` from `promocoes` where ((`promocoes`.`ativo` = 1) and (curdate() between `promocoes`.`data_inicio` and `promocoes`.`data_fim`)) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vw_promocoes_cards`
--

/*!50001 DROP VIEW IF EXISTS `vw_promocoes_cards`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 SQL SECURITY DEFINER */
/*!50001 VIEW `vw_promocoes_cards` AS select `p`.`id_promocao` AS `id_promocao`,`p`.`id_equipamento` AS `id_equipamento`,`e`.`nome` AS `nome`,`e`.`preco_dia` AS `preco_dia`,`p`.`preco_promocional` AS `preco_promocional`,`p`.`data_inicio` AS `data_inicio`,`p`.`data_fim` AS `data_fim`,`p`.`ativo` AS `ativo` from (`promocoes` `p` join `equipamentos` `e` on((`e`.`id_equipamento` = `p`.`id_equipamento`))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-08 18:53:43
