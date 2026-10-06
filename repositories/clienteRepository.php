<?php

require_once __DIR__ . "/../config/conexao.php";

class ClienteRepository
{
    public function login($userEmail, $password)
    {
        $pdo = Conexao::getInstancia();

        $sql = "SELECT * FROM usuarios WHERE email = ? and senha = ?;";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userEmail, $password]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}