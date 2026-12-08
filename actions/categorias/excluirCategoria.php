<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../repositories/CategoriaRepository.php";

$paginaAnterior = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL . "/pages/home.php";

$paginaAnterior = preg_replace('/([?&])erro=[^&]*&?/', '$1', $paginaAnterior);
$paginaAnterior = rtrim($paginaAnterior, '?&');

function urlStatus($pagina, $codigo)
{
    $separador = (strpos($pagina, '?') === false) ? '?' : '&';
    return $pagina . $separador . "status=" . $codigo;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . urlStatus($paginaAnterior, "method"));
    exit;
}

$idCategoria = $_POST["id_categoria"] ?? "";

if($idCategoria == ""){
    header("Location: " . urlStatus($paginaAnterior, "vazio"));
    exit;
}

try {
    $categoriaRepository = new CategoriaRepository();
    $categoriaRepository->excluirCategoria($idCategoria);
} catch (PDOException $e) {
    error_log("Erro no cadastro: " . $e->getMessage());

    if ((int) $e->errorInfo[1] === 1451) {
        header("Location: " . urlStatus($paginaAnterior, "comEquipamentos"));
        exit;
    }

    header("Location: " . urlStatus($paginaAnterior, "banco"));
    exit;
}

header("Location: " . urlStatus($paginaAnterior, "sucessoApagar"));
exit;
