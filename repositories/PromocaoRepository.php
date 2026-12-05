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

    public function editarPromocao($idPromocao, $idEquipamento, $precoPromocional, $dataInicio, $dataFim, $ativo)
    {
        $pdo = Conexao::getInstancia();

        $sql = "UPDATE promocoes
                SET id_equipamento = :id_equipamento,
                    preco_promocional = :preco_promocional,
                    data_inicio = :data_inicio,
                    data_fim = :data_fim,
                    ativo = :ativo
                WHERE id_promocao = :id_promocao;";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":id_equipamento" => $idEquipamento,
            ":preco_promocional" => $precoPromocional,
            ":data_inicio" => $dataInicio,
            ":data_fim" => $dataFim,
            ":ativo" => $ativo,
            ":id_promocao" => $idPromocao
        ]);
    }

    public function excluirPromocao($idPromocao)
    {
        $pdo = Conexao::getInstancia();

        $sql = "DELETE FROM promocoes WHERE id_promocao = :id_promocao;";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([":id_promocao" => $idPromocao]);
    }

}