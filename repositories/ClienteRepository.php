<?php

require_once __DIR__ . "/../config/conexao.php";

class ClienteRepository
{
    public function criar($idUsuario, $cpfCnpj, $telefone, $cep, $endereco, $cidade, $estado)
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

    public function pegarDadosPorId($id)
    {
        $pdo = Conexao::getInstancia();

        $sql = "SELECT * FROM vw_pegar_dados_cliente WHERE id_cliente = ?;";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $id
        ]);

        return $stmt->fetch();
    }

    public function pegarDadosPorIdUsuario($id)
    {
        $pdo = Conexao::getInstancia();

        $sql = "SELECT v.* FROM vw_pegar_dados_cliente v JOIN usuarios u ON v.id_usuario = u.id_usuario WHERE v.id_usuario = ?;";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $id
        ]);

        return $stmt->fetch();
    }


    public function atualizar($idUsuario, $nome, $email, $cpfCnpj, $telefone, $cep, $endereco, $cidade, $estado)
    {
        $pdo = Conexao::getInstancia();

        try {
            $pdo->beginTransaction();

            // Atualiza a tabela usuarios
            $sqlUsuario = "
            UPDATE usuarios
            SET nome = ?,
                email = ?,
                data_atualizacao = NOW()
            WHERE id_usuario = ?
        ";

            $stmtUsuario = $pdo->prepare($sqlUsuario);

            $stmtUsuario->execute([
                $nome,
                $email,
                $idUsuario
            ]);

            // Atualiza a tabela clientes
            $sqlCliente = "
            UPDATE clientes
            SET cpf_cnpj = ?,
                telefone = ?,
                cep = ?,
                endereco = ?,
                cidade = ?,
                estado = ?
            WHERE id_usuario = ?
        ";

            $stmtCliente = $pdo->prepare($sqlCliente);

            $stmtCliente->execute([
                $cpfCnpj,
                $telefone,
                $cep,
                $endereco,
                $cidade,
                $estado,
                $idUsuario
            ]);

            $pdo->commit();

            return true;
        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }
}
