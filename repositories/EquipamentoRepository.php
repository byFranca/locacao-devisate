<?php

require_once __DIR__ . "/../config/conexao.php";

class EquipamentoRepository
{
    public function buscarPorId($id)
    {
        $pdo = Conexao::getInstancia();

        $sql = "SELECT
                    e.*,
                    c.nome AS categoria,
                    m.nome AS marca
                FROM equipamentos e
                INNER JOIN categorias c
                    ON e.id_categoria = c.id_categoria
                INNER JOIN marcas m
                    ON e.id_marca = m.id_marca
                WHERE e.id_equipamento = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarTodos() {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT * FROM vw_mostrar_equipamentos;";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }
}
