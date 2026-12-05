<?php

require_once __DIR__ . "/../config/conexao.php";

class PromocaoRepository
{
    public function pegarPromocoes()
    {
        $pdo = Conexao::getInstancia();

        $sql = "SELECT * FROM vw_promocoes_cards;";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function cadastrarPromocao($idEquipamento, $precoPromocional, $dataInicio, $dataFim, $ativo)
    {
        $pdo = Conexao::getInstancia();

        $sql = "INSERT INTO promocoes (id_equipamento, preco_promocional, data_inicio, data_fim, ativo)
                VALUES (:id_equipamento, :preco_promocional, :data_inicio, :data_fim, :ativo);";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":id_equipamento" => $idEquipamento,
            ":preco_promocional" => $precoPromocional,
            ":data_inicio" => $dataInicio,
            ":data_fim" => $dataFim,
            ":ativo" => $ativo
        ]);
    }

}   