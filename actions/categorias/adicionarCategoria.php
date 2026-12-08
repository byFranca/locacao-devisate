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

function pegar($chave)
{
    $retorno = $_POST[$chave] ?? "";
    return is_string($retorno) ? $retorno : "";
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . urlStatus($paginaAnterior, "method"));
    exit;
}

$nome = pegar("nome");
$descricao = pegar("descricao");

if ($nome == "" || $descricao == "") {
    header("Location: " . urlStatus($paginaAnterior, "campos"));
    exit;
}

try {
    $categoriaRepository = new CategoriaRepository();
    $categoriaRepository->cadastrarCategoria($nome, $descricao);
} catch (PDOException $e) {
    error_log("Erro no cadastro: " . $e->getMessage());
    header("Location: " . urlStatus($paginaAnterior, "banco"));
    exit;
}

header("Location: " . urlStatus($paginaAnterior, "sucesso"));
exit;
