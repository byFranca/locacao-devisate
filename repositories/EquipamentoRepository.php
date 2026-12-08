<?php

require_once __DIR__ . "/../config/conexao.php";

class EquipamentoRepository
{
    public function buscarPorId($id)
    {
        $pdo = Conexao::getInstancia();

        $sql = "SELECT * FROM vw_mostrar_equipamentos WHERE id_equipamento = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarImagens($id)
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT * from imagem_equipamentos WHERE id_equipamento = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        return $stmt->fetchall(PDO::FETCH_ASSOC);
    }
    public function salvarImagem($id, $urlImagem)
    {
        $pdo = Conexao::getInstancia();
        $sql = "INSERT INTO imagem_equipamentos (id_equipamento,caminho,ordem) VALUES (?,?,1)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id, $urlImagem]);
    }


    public function filtrar($filtro)
    {
        //que ngc diabolico vey, se alguem quiser deixar isso mais facil,
        //fica a vontade kkkkk
        $pdo = Conexao::getInstancia();
        $sql = "SELECT * FROM vw_mostrar_equipamentos
        WHERE 1 = 1";

        $parametros = [];

        // parte do nome
        $busca = $filtro["busca"] ?? "";

        if (is_string($busca) && trim($busca) !== "") {
            $busca = trim($busca);

            $sql .= " AND (
                nome LIKE :busca_nome
                OR marca LIKE :busca_marca
                OR modelo LIKE :busca_modelo
            )";

            $termo = "%" . $busca . "%";
            $parametros["busca_nome"] = $termo;
            $parametros["busca_marca"] = $termo;
            $parametros["busca_modelo"] = $termo;
        }

        //parte da marca

        if ($filtro["marca"] !== "") {
            $sql .= " AND id_marca = :marca";
            $parametros["marca"] = $filtro["marca"];
        }

        // categoria
        $categorias = $filtro["categorias"] ?? [];
        if (!empty($categorias)) {
            $parametroCat = [];

            foreach ($categorias as $i => $id) {
                $chave = "categoria_" . $i;

                $parametroCat[] = ":" . $chave;
                $parametros[$chave] = $id;
            }

            $sql .= " AND id_categoria IN ("
                . implode(", ", $parametroCat)
                . ")";
        }

        //preco maximo

        $precoMax = $filtro["preco_max"] ?? "";

        if ($precoMax !== "" && is_numeric($precoMax) && $precoMax >= 0) {
            $sql .= " AND COALESCE(preco_promocao, preco_dia) <= :preco_max";

            $parametros["preco_max"] = $precoMax;
        }

        // se tem no estoque

        if ($filtro["somente_disponiveis"] == 1) {
            $sql .= " AND disponivel > 0";
        }

        // ordem
        $ordem = $filtro["ordem"] ?? "";

        $ordensPermitidas = [
            "id_equipamento" => "id_equipamento ASC",
            "nome" => "nome ASC",
            "menor_preco" => "COALESCE(preco_promocao, preco_dia) ASC",
            "maior_preco" => "COALESCE(preco_promocao, preco_dia) DESC"
        ];

        if (isset($ordensPermitidas[$ordem])) {
            $sql .= " ORDER BY " . $ordensPermitidas[$ordem];
        } else {
            $sql .= " ORDER BY id_equipamento ASC";
        }


        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll();
    }

    public function filtrarAdm($filtro)
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT * FROM vw_equipamentos_admin 
        WHERE 1 = 1";

        $parametros = [];

        //busca
        $busca = $filtro["busca"];
        if ($busca != "") {
            $sql .= " AND (nome LIKE :busca1 OR id_equipamento LIKE :busca2)";
            $parametros["busca1"] = "%" . $busca . "%";
            $parametros["busca2"] = "%" . $busca . "%";
        }

        //categoria
        $categoria = $filtro["categoria"];
        if ($categoria != "") {
            $sql .= " AND id_categoria = :categoria";
            $parametros["categoria"] = $categoria;
        }

        //marca
        $marca = $filtro["marca"];
        if ($marca != "") {
            $sql .= " AND id_marca = :marca";
            $parametros["marca"] = $marca;
        }

        //ativo
        $ativo = $filtro["ativo"];
        if (is_string($ativo) && $ativo != "") {
            $sql .= " AND ativo = :ativo";
            $parametros["ativo"] = $ativo;
        }

        $sql .= " ORDER BY id_equipamento";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);
        return $stmt->fetchAll();
    }

    public function pegarDados()
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT 
            COUNT(*) AS total_equipamentos,
            COUNT(CASE WHEN ativo = 1 THEN 1 END) AS total_ativos,
            COUNT(CASE WHEN preco_promocao is not null THEN 1 END) as total_em_promocao
        FROM vw_equipamentos_admin;
        ";
        $stmt = $pdo->query($sql);
        return $stmt->fetch();
    }

    public function apagarFoto($id)
    {
        $pdo = Conexao::getInstancia();
        $sql = "DELETE FROM imagem_equipamentos WHERE id_equipamento = ?;";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
    }

    public function editarEquipamento($id, $precoDia, $total, $disponivel, $ativo, $idCategoria)
    {
        $pdo = Conexao::getInstancia();
        $sql = "UPDATE equipamentos
            SET preco_dia = ?, quantidade_total = ?, quantidade_disponivel = ?, ativo = ?, id_categoria = ?
            WHERE id_equipamento = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $precoDia,
            $total,
            $disponivel,
            $ativo,
            $idCategoria,
            $id,
        ]);
    }

    public function pegarPrecoEQuantidade($id)
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT preco_dia, preco_promocao, disponivel FROM vw_mostrar_equipamentos WHERE id_equipamento = ?;";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $equipamento = $stmt->fetch();
        if (!$equipamento) {
            return null;
        }
        return [!is_null($equipamento["preco_promocao"]) ? $equipamento["preco_promocao"] : $equipamento["preco_dia"], $equipamento["disponivel"]];
    }

    public function buscarTodos()
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT * FROM vw_mostrar_equipamentos";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function criar($nome, $descricao, $modelo, $motor, $preco_dia, $quantidade_disponivel, $quantidade_total, $ativo, $id_categoria, $id_marca)
    {
        $pdo = Conexao::getInstancia();
        $sql = "INSERT INTO equipamentos(nome, descricao, modelo, motor, preco_dia, quantidade_disponivel, quantidade_total, ativo, id_categoria, id_marca)
            VALUES(?,?,?,?,?,?,?,?,?,?);";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $nome,
            $descricao,
            $modelo,
            $motor,
            $preco_dia,
            $quantidade_disponivel,
            $quantidade_total,
            $ativo,
            $id_categoria,
            $id_marca
        ]);
    }

    public function atualizar($id_equipamento, $nome, $descricao, $modelo, $motor, $preco_dia, $quantidade_disponivel, $quantidade_total, $ativo, $id_categoria, $id_marca)
    {
        $pdo = Conexao::getInstancia();
        $sql = "UPDATE equipamentos
            SET nome = ?,
                descricao = ?,
                modelo = ?,
                motor = ?,
                preco_dia = ?,
                quantidade_disponivel = ?,
                quantidade_total = ?,
                ativo = ?,
                id_categoria = ?,
                id_marca = ?
            WHERE id_equipamento = ?;";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $nome,
            $descricao,
            $modelo,
            $motor,
            $preco_dia,
            $quantidade_disponivel,
            $quantidade_total,
            $ativo,
            $id_categoria,
            $id_marca,
            $id_equipamento
        ]);
    }

    function excluir($idEquipamento)
    {
        $pdo = Conexao::getInstancia();
        $sql = "DELETE FROM equipamentos where id_equipamento = ?;";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $idEquipamento
        ]);
    }

    function situacaoPorEquipamento()
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT 
            COUNT(CASE WHEN ativo = 0 THEN 1 END) AS inativos,
            COUNT(CASE WHEN ativo = 1 AND quantidade_disponivel > 0 THEN 1 END) AS disponiveis,
            COUNT(CASE WHEN ativo = 1 AND quantidade_disponivel = 0 THEN 1 END) AS esgotados
        FROM equipamentos;";

        $stmt = $pdo->query($sql);
        return $stmt->fetch();
    }

    function promocoesPorEquipamento()
    {
        $pdo = Conexao::getInstancia();
        $sql = "SELECT 
            COUNT(CASE WHEN preco_promocao IS NOT NULL THEN 1 END) as com_promocao,
            COUNT(CASE WHEN preco_promocao IS NULL THEN 1 END) as sem_promocao
        FROM vw_equipamentos_admin;";

        $stmt = $pdo->query($sql);
        return $stmt->fetch();
    }

}
