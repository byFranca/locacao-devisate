<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";

$paginaAnterior = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL . "/pages/home.php";

function urlStatus($pagina, $codigo)
{
    $pagina = preg_replace('/([?&])status=[^&]*(&|$)/', '$1', $pagina);
    $pagina = rtrim($pagina, "?&");
    $separador = (strpos($pagina, '?') === false) ? '?' : '&';
    return $pagina . $separador . "status=" . $codigo;
}

function pegar($chave)
{
    $valor = $_POST[$chave] ?? "";
    return is_string($valor) ? $valor : "";
}

$idEquipamento = pegar("id_equipamento");

if ($idEquipamento === "") {
    header("Location: " . urlStatus($paginaAnterior, "erroExcluir"));
    exit;
}

try {
    $equipamentoRepository = new EquipamentoRepository();
    $equipamentoRepository->excluir($idEquipamento);
    header("Location: " . urlStatus($paginaAnterior, "excluido"));
    exit;
} catch (PDOException $e) {
    error_log("erro: " . $e->getMessage());

    if ($e->getCode() == "23000") {
        header("Location: " . urlStatus($paginaAnterior, "emUso"));
        exit;
    }

    header("Location: " . urlStatus($paginaAnterior, "banco"));
    exit;
}
