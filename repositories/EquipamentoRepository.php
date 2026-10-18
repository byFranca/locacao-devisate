<?php

require_once __DIR__ . "/../config/conexao.php";

class EquipamentoRepository
{
    public function buscarPorId($id)
    {
        $pdo = Conexao::getInstancia();

        $sql = "SELECT
                    e.*,
                    p.preco_promocional as preco_promocao,
                    c.nome AS categoria,
                    m.nome AS marca
                FROM equipamentos e
                INNER JOIN categorias c
                    ON e.id_categoria = c.id_categoria
                INNER JOIN marcas m
                    ON e.id_marca = m.id_marca
				left join promocoes p
                on e.id_equipamento = p.id_equipamento
                WHERE e.id_equipamento = ?";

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
            $sql .= " AND estoque > 0";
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
}
