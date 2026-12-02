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

}
