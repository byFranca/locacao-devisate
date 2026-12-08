<?php
require_once __DIR__ . "/../config/conexao.php";

class MarcaRepository
{

    function buscarTodas()
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT * FROM marcas;";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    function equipamentosPorMarca()
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT marca, COUNT(*) AS total
            FROM vw_equipamentos_admin
            GROUP BY marca
            ORDER BY total DESC
            LIMIT 5";
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
