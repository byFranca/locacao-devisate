<?php
require_once __DIR__ . "/../config/conexao.php";

class CategoriaRepository{

    function buscarTodas(){
        $pdo = Conexao::getInstancia();
        $sql = "SELECT id_categoria, nome FROM categorias;";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();

    }
}