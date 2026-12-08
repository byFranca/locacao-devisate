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

    function buscarCards()
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT m.id_marca, m.nome,
            COUNT(e.id_equipamento) AS total_equipamentos
            FROM marcas m
            LEFT JOIN equipamentos e
            ON e.id_marca = m.id_marca
            GROUP BY m.id_marca;";

        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    function cadastrarMarca($nome)
    {
        $pdo = Conexao::getInstancia();
        $sql = "INSERT INTO marcas(nome)
            VALUES(?);";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome]);

    }

    function excluirMarca($idMarca){
        $pdo = Conexao::getInstancia();
        $sql = "DELETE FROM marcas WHERE id_marca = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idMarca]);
    }
}
