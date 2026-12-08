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
$idEquipamento = pegar("id_equipamento");
$precoPromocional = pegar("preco_promocional");
$dataInicio = pegar("data_inicio");
$dataFim = pegar("data_fim");
$ativo = pegar("ativo") === "1" ? 1 : 0;

if ($idPromocao == "" || !is_numeric($idPromocao)) {
    header("Location: " . urlStatus($paginaAnterior, "vazio"));
    exit;
}

if ($idEquipamento == "" || $precoPromocional == "" || $dataInicio == "" || $dataFim == "") {
    header("Location: " . urlStatus($paginaAnterior, "campos"));
    exit;
}

if (!is_numeric($precoPromocional) || $precoPromocional < 0) {
    header("Location: " . urlStatus($paginaAnterior, "preco"));
    exit;
}

if ($dataFim < $dataInicio) {
    header("Location: " . urlStatus($paginaAnterior, "datas"));
    exit;
}

try {
    $promocaoRepository = new PromocaoRepository();
    $promocaoRepository->editarPromocao((int) $idPromocao, (int) $idEquipamento, (float) $precoPromocional, $dataInicio, $dataFim, $ativo);
} catch (PDOException $e) {
    error_log("Erro na edicao da promocao: " . $e->getMessage());
    header("Location: " . urlStatus($paginaAnterior, "banco"));
    exit;
}

header("Location: " . urlStatus($paginaAnterior, "sucessoEditar"));
exit;