<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../repositories/MarcaRepository.php";

exigirPerfil(["ADMIN", "SUPER-ADMIN"]);

$paginaAnterior = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL . "/pages/home.php";

$paginaAnterior = preg_replace('/([?&])status=[^&]*&?/', '$1', $paginaAnterior);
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

$idMarca = $_POST["id_marca"] ?? "";

if ($idMarca == "") {
    header("Location: " . urlStatus($paginaAnterior, "vazio"));
    exit;
}

try {
    $marcaRepository = new MarcaRepository();
    $marcaRepository->excluirMarca($idMarca);
} catch (PDOException $e) {
    error_log("Erro ao excluir a marca: " . $e->getMessage());


    if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
        header("Location: " . urlStatus($paginaAnterior, "comEquipamentos"));
        exit;
    }

    header("Location: " . urlStatus($paginaAnterior, "banco"));
    exit;
}

header("Location: " . urlStatus($paginaAnterior, "sucessoApagar"));
exit;
