<?php
// Confira: use o mesmo require da conexão que está no seu EquipamentoRepository
require_once __DIR__ . "/../config/conexao.php";

class ManutencaoRepository
{
    public function listar()
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT m.*, e.nome
            FROM manutencoes m
            JOIN equipamentos e ON e.id_equipamento = m.id_equipamento
            ORDER BY m.data_agendada DESC, m.id_manutencao DESC";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function adicionar($idEquipamento, $quantidade, $tipo, $descricao, $dataAgendada)
    {
        $pdo = Conexao::getInstancia();
        $sql = "INSERT INTO manutencoes
            (id_equipamento, quantidade, tipo, descricao, data_agendada)
            VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idEquipamento, $quantidade, $tipo, $descricao, $dataAgendada]);
        return (int) $pdo->lastInsertId();
    }

    public function estaEmManutencao($idEquipamento)
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT COUNT(*) FROM manutencoes
            WHERE id_equipamento = ? AND status = 'EM_ANDAMENTO'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idEquipamento]);
        return $stmt->fetchColumn() > 0;
    }

    // Inicia a manutenção e inativa o equipamento.
    // Retorna false se não estiver agendada ou se o equipamento já estiver em manutenção.
    public function iniciar($idManutencao)
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT id_equipamento FROM manutencoes WHERE id_manutencao = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idManutencao]);
        $idEquipamento = $stmt->fetch();

        if ($idEquipamento === false || $this->estaEmManutencao($idEquipamento)) {
            return false;
        }
        $sql = "UPDATE manutencoes m
            JOIN equipamentos e ON e.id_equipamento = m.id_equipamento
            SET m.status = 'EM_ANDAMENTO', e.ativo = 0
            WHERE m.id_manutencao = ? AND m.status = 'AGENDADA'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idManutencao]);
        return $stmt->rowCount() > 0;
    }

    public function concluir($idManutencao, $custo)
    {
        $pdo = Conexao::getInstancia();
        $sql = "UPDATE manutencoes m
            JOIN equipamentos e ON e.id_equipamento = m.id_equipamento
            SET m.status = 'CONCLUIDA', m.data_conclusao = CURDATE(), m.custo = ?, e.ativo = 1
            WHERE m.id_manutencao = ? AND m.status = 'EM_ANDAMENTO'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$custo, $idManutencao]);
        return $stmt->rowCount() > 0;
    }

    public function cancelar($idManutencao)
    {
        $pdo = Conexao::getInstancia();

        $sql = "UPDATE manutencoes m
            JOIN equipamentos e ON e.id_equipamento = m.id_equipamento
            SET m.status = 'CANCELADA', e.ativo = 1
            WHERE m.id_manutencao = ? AND m.status = 'EM_ANDAMENTO'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idManutencao]);

        if ($stmt->rowCount() > 0) {
            return true;
        }

        $sql = "UPDATE manutencoes SET status = 'CANCELADA'
            WHERE id_manutencao = ? AND status = 'AGENDADA'";
        // Agendada: só cancela, sem mexer no equipamento
        $stmt = $pdo->prepare();
        $stmt->execute([$idManutencao]);
        return $stmt->rowCount() > 0;
    }
}
