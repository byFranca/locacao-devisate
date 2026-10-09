<?php

require_once __DIR__ . "/../config/conexao.php";

class UsuarioRepository
{
    public function buscarPorEmail($email)
    {
        $pdo = Conexao::getInstancia();

        $sql = "SELECT id_usuario, nome, senha, perfil
                FROM usuarios
                WHERE email = ? AND ativo = 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function criar($nome, $email, $senha, $perfil = "CLIENTE"){
        $pdo = Conexao::getInstancia();
        $sql = "INSERT INTO usuarios (nome, email, senha, perfil)
            VALUES (?, ?, ?, ?);";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $email, $senha, $perfil]);

        return $pdo->lastInsertId();
    }

}