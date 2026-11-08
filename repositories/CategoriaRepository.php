<?php
require_once __DIR__ . "/../config/conexao.php";

class CategoriaRepository
{

    function buscarTodas()
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT id_categoria, nome FROM categorias;";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function buscarCards()
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT c.id_categoria, c.nome, c.descricao,
            COUNT(e.id_equipamento) AS total_equipamentos
            FROM categorias c
            LEFT JOIN equipamentos e ON e.id_categoria = c.id_categoria
            GROUP BY c.id_categoria;";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function cadastrarCategoria($nome, $descricao){
        $pdo = Conexao::getInstancia();
        $sql = "INSERT INTO categorias(nome, descricao)
            VALUES(?,?);";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $descricao]);
    }

    public function excluirCategoria($id){
        $pdo = Conexao::getInstancia();
        $sql = "DELETE FROM categorias WHERE id_categoria = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
    }
}
