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

        return $stmt->fetch();
    }

    public function criar($nome, $email, $senhaHash, $perfil = "CLIENTE")
    {
        $pdo = Conexao::getInstancia();

        $sql = "INSERT INTO usuarios (nome, email, senha, perfil)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $email, $senhaHash, $perfil]);

        return (int) $pdo->lastInsertId();
    }

    public function bucarTodos(){
        $pdo = Conexao::getInstancia();
        $sql = "SELECT * FROM vw_mostrar_clientes;";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }
}
