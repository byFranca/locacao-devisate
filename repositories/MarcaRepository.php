<?php
require_once __DIR__ . "/../config/conexao.php";

class MarcaRepository{

    function buscarTodas(){
        $pdo = Conexao::getInstancia();
        $sql = "SELECT * FROM marcas;";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();

    }
}