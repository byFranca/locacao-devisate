<?php

require_once __DIR__ . "/../config/conexao.php";

class ClienteRepository
{
    public function criar($idUsuario, $cpfCnpj, $telefone,$cep, $endereco, $cidade, $estado)
    {
        $pdo = Conexao::getInstancia();

        $sql = "INSERT INTO clientes (id_usuario, cpf_cnpj, telefone, cep, endereco, cidade, estado)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $idUsuario,
            $cpfCnpj,
            $telefone,
            $cep,
            $endereco,
            $cidade,
            $estado,
        ]);

        return (int) $pdo->lastInsertId();
    }
}
