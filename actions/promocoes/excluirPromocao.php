<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../repositories/PromocaoRepository.php";

$paginaAnterior = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL . "/pages/home.php";

$paginaAnterior = preg_replace('/([?&])erro=[^&]*&?/', '$1', $paginaAnterior);
$paginaAnterior = rtrim($paginaAnterior, '?&');

function urlStatus($pagina, $codigo)
{
    $separador = (strpos($pagina, '?') === false) ? '?' : '&';
    return $pagina . $separador . "status=" . $codigo;
}

function pegar($chave)
{
    $retorno = $_POST[$chave] ?? "";
    return is_string($retorno) ? $retorno : "";
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . urlStatus($paginaAnterior, "method"));
    exit;
}

$idPromocao = pegar("id_promocao");

if ($idPromocao == "" || !is_numeric($idPromocao)) {
    header("Location: " . urlStatus($paginaAnterior, "vazio"));
    exit;
}

try {
    $promocaoRepository = new PromocaoRepository();
    $promocaoRepository->excluirPromocao((int) $idPromocao);
} catch (PDOException $e) {
    error_log("Erro na exclusao da promocao: " . $e->getMessage());
    header("Location: " . urlStatus($paginaAnterior, "banco"));
    exit;
}

header("Location: " . urlStatus($paginaAnterior, "sucessoApagar"));
exit;