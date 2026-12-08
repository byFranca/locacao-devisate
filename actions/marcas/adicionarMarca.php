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

$nome = $_POST["nome"] ?? "";
$nome = is_string($nome) ? trim($nome) : "";

if ($nome === "") {
    header("Location: " . urlStatus($paginaAnterior, "campos"));
    exit;
}

try {
    $marcaRepository = new MarcaRepository();
    $marcaRepository->cadastrarMarca($nome);
} catch (PDOException $e) {
    error_log("Erro no cadastro da marca: " . $e->getMessage());
    header("Location: " . urlStatus($paginaAnterior, "banco"));
    exit;
}

header("Location: " . urlStatus($paginaAnterior, "sucesso"));
exit;
