<?php
require_once __DIR__ . "/../config/conexao.php";

class LocacoesRepository
{
    public function add($idUsuario, $idEquipamento, $quantidade, $dataInicio, $dataPrevistaDevolucao, $precoDiaContratado, $valorTotal, $localObra, $obsercacao, $status = "PENDENTE")
    {
        $pdo = Conexao::getInstancia();
        $sql = "INSERT INTO locacoes
            (id_usuario, id_equipamento, quantidade, data_inicio, data_prevista_devolucao,
	        preco_dia_contratado, valor_total, local_obra, observacao, status)
            VALUES(?,?,?,?,?,?,?,?,?,?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $idUsuario,
            $idEquipamento,
            $quantidade,
            $dataInicio,
            $dataPrevistaDevolucao,
            $precoDiaContratado,
            $valorTotal,
            $localObra,
            $obsercacao,
            $status
        ]);
    }

    public function atualizarStatusAutomatico()
    {
        $pdo = Conexao::getInstancia();
        $sql = "UPDATE locacoes
            SET status = 'ATIVA'
            WHERE status = 'PENDENTE' AND data_inicio <= ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([date("Y-m-d")]);
        return $stmt->rowCount();
    }
}
