<?php
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";

$paginaAnterior = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL . "/pages/home.php";

$paginaAnterior = preg_replace('/([?&])erro=[^&]*&?/', '$1', $paginaAnterior);
$paginaAnterior = rtrim($paginaAnterior, '?&');

function urlStatus($pagina, $codigo)
{
    $separador = (strpos($pagina, '?') === false) ? '?' : '&';
    return $pagina . $separador . "status=" . $codigo;
}

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: " . urlStatus($paginaAnterior, "method"));
    exit;
}

$idEquipamento = $_POST["idEquipamento"] ?? "";

if(!filter_var($idEquipamento, FILTER_VALIDATE_INT) || $idEquipamento == ""){
    header("Location: " . urlStatus($paginaAnterior, "idError"));
    exit;
}

$equipamentoRepository = new EquipamentoRepository();
try {
    $equipamentoRepository->apagarFoto($idEquipamento);
} catch (PDOException $e) {
    header("Location: " . urlStatus($paginaAnterior, "apagarErro"));
    exit;
}

header("Location: " . urlStatus($paginaAnterior, "apagarSucesso"));
exit;