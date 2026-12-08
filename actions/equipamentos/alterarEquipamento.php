<?php
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";

$paginaAnterior = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL . "/pages/home.php";

$paginaAnterior = preg_replace('/([?&])(erro|status)=[^&]*&?/', '$1', $paginaAnterior);
$paginaAnterior = rtrim($paginaAnterior, '?&');

function urlStatus($pagina, $codigo)
{
    $separador = (strpos($pagina, '?') === false) ? '?' : '&';
    return $pagina . $separador . "status=" . $codigo;
}

function pegar($chave)
{
    $valor = $_POST[$chave] ?? "";
    return is_string($valor) ? $valor : "";
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . urlStatus($paginaAnterior, "method"));
    exit;
}

$idEquipamento = filter_var(pegar("id_equipamento"), FILTER_VALIDATE_INT);
$total = filter_var(pegar("total"), FILTER_VALIDATE_INT);
$disponivel = filter_var(pegar("disponiveis"), FILTER_VALIDATE_INT);
$ativo = pegar("ativo");
$idCategoria = filter_var(pegar("categoria"), FILTER_VALIDATE_INT);
$precoDia = pegar("preco");


if ($idEquipamento === false || $idEquipamento <= 0 || $idCategoria === false || $idCategoria <= 0) {
    header("Location: " . urlStatus($paginaAnterior, "dados"));
    exit;
}

if ($total === false || $total < 0 || $disponivel === false || $disponivel < 0) {
    header("Location: " . urlStatus($paginaAnterior, "quantidade"));
    exit;
}

if (!in_array($ativo, ["0", "1"], true)) {
    header("Location: " . urlStatus($paginaAnterior, "dados"));
    exit;
}

if (!is_numeric($precoDia) || (float) $precoDia <= 0) {
    header("Location: " . urlStatus($paginaAnterior, "preco"));
    exit;
}

$precoDia = (float) $precoDia;

if ($disponivel > $total) {
    header("Location: " . urlStatus($paginaAnterior, "quantidade"));
    exit;
}

$equipamentoRepository = new EquipamentoRepository();

try {
    $equipamentoRepository->editarEquipamento($idEquipamento, $precoDia, $total, $disponivel, $ativo, $idCategoria);
    header("Location: " . urlStatus($paginaAnterior, "sucesso"));
    exit;
} catch (PDOException $e) {
    error_log($e->getMessage());
    header("Location: " . urlstatus($paginaAnterior, "erro_banco"));
    exit;
}
