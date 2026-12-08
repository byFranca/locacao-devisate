<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";


exigirPerfil(["GERENTE", "ADMIN", "SUPER-ADMIN"]);

$ativosPermitidos = ["0", "1"];

// ATENÇÃO: ajuste o caminho se o formulário estiver em outra pasta
$urlFormulario = BASE_URL . "/pages/admin/gerenciarEquipamento.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . $urlFormulario);
    exit;
}

function pegar($chave)
{
    $valor = $_POST[$chave] ?? "";
    return is_string($valor) ? trim($valor) : "";
}

$idEquipamento = pegar("id_equipamento");
$nome = pegar("nome");
$descricao = pegar("descricao");
$modelo = pegar("modelo");
$motor = pegar("motor");
$idMarca = pegar("id_marca");
$idCategoria = pegar("id_categoria");
$precoDia = pegar("preco_dia");
$total = pegar("total");
$disponivel = pegar("disponivel");
$ativo = pegar("ativo");


function voltarComErro($erro)
{
    global $urlFormulario, $idEquipamento;

    $url = $urlFormulario . "?";
    if ($idEquipamento !== "") {
        $url .= "id=" . urlencode($idEquipamento) . "&";
    }
    header("Location: " . $url . "erro=" . $erro);
    exit;
}



if (
    $nome === "" || $modelo === "" || $motor === "" || $descricao === "" ||
    $idMarca === "" || $idCategoria === "" || $precoDia === "" ||
    $total === "" || $disponivel === "" || $ativo === ""
) {
    voltarComErro("vazio");
}

if (mb_strlen($nome) > 150 || mb_strlen($modelo) > 100 || mb_strlen($motor) > 100) {
    voltarComErro("tamanho");
}

if (mb_strlen($descricao) > 250) {
    voltarComErro("descricao");
}

if (!in_array($ativo, $ativosPermitidos, true)) {
    voltarComErro("status");
}


$precoDia = filter_var($precoDia, FILTER_VALIDATE_FLOAT);
if ($precoDia === false || $precoDia < 0) {
    voltarComErro("preco");
}

$total = filter_var($total, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]);
$disponivel = filter_var($disponivel, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]);
if ($total === false || $disponivel === false) {
    voltarComErro("estoque");
}

if ($disponivel > $total) {
    voltarComErro("disponivel");
}


try {
    $equipamentoRepository = new EquipamentoRepository();
    if ($idEquipamento !== "") {
        $equipamento = $equipamentoRepository->buscarPorId($idEquipamento);
        if (!$equipamento) {
            header("Location: " . $urlFormulario . "?erro=equipamento");
            exit;
        }

        $equipamentoRepository->atualizar($idEquipamento, $nome, $descricao, $modelo, $motor, $precoDia, $total, $disponivel, (int) $ativo, $idCategoria, $idMarca);

        header("Location: " . $urlFormulario . "?erro=ok");
        exit;
    }

    $equipamentoRepository->criar($nome, $descricao, $modelo, $motor, $precoDia, $total, $disponivel, (int) $ativo, $idCategoria, $idMarca);
    header("Location: " . $urlFormulario . "?criar=ok");
    exit;
} catch (PDOException $e) {
    error_log("Erro no cadastro: " . $e->getMessage());
    voltarComErro("banco");
}
