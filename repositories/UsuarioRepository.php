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

    public function buscarPorId($id)
    {
        $pdo = Conexao::getInstancia();

        $sql = "SELECT id_usuario, nome, senha, perfil
                FROM usuarios
                WHERE id_usuario = ?;";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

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

    public function filtrar($filtro){
        $pdo = Conexao::getInstancia();
        $sql = "SELECT * FROM vw_mostrar_clientes
        WHERE 1=1";

        $parametros =[];
        $busca = $filtro["busca"];

        if(is_string($busca) && trim($busca) !== ""){
            $sql .= " AND nome like :busca ";
            $parametros["busca"] = "%" . $busca . "%";
        }

        $tipo = $filtro["tipo"];
        if($tipo !== "" && is_string($tipo)){
            if($tipo == "pf"){
                $sql .= " AND CHAR_LENGTH(documento) = 11 ";
            }
            if($tipo == "pj"){
                $sql .= " AND CHAR_LENGTH(documento) = 14 ";
            }
        }

        $ativo = $filtro["ativo"];
        if(is_string($ativo) && $ativo !== ""){
            if($ativo == "1"){
                $sql .= " AND ativo = 1 ";
            }
            if($ativo == "0"){
                $sql .= " AND ativo = 0 ";
            }
        }
        


        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->fetchAll();
    }

    function alterarPerfil($id, $perfilNovo, $ativoNovo){
        $pdo = Conexao::getInstancia();
        $sql = "UPDATE usuarios SET perfil = ? , ativo = ? WHERE id_usuario = ?;";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$perfilNovo, $ativoNovo, $id]);
    }

    function pegarDados(){
        $pdo = Conexao::getInstancia();
        $sql = "SELECT 
            COUNT(*) AS total_usuarios,
            COUNT(CASE WHEN perfil = 'GERENTE' THEN 1 END) AS total_gerentes,
            COUNT(CASE WHEN ativo = 1 THEN 1 END) as total_ativos
        FROM usuarios;
        ";
        $stmt = $pdo->query($sql);
        return $stmt->fetch();
    }
}
