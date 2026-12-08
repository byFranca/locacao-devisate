<?php
// Parte repetida das actions de manutenção
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../repositories/ManutencaoRepository.php";

exigirPerfil(["ADMIN", "SUPER-ADMIN", "GERENTE"]);

function voltar($codigo)
{
    $pagina = $_SERVER["HTTP_REFERER"] ?? BASE_URL . "/pages/home.php";
    $pagina = preg_replace('/([?&])(erro|status)=[^&]*&?/', '$1', $pagina);
    $pagina = rtrim($pagina, '?&');
    $separador = (strpos($pagina, '?') === false) ? '?' : '&';

    header("Location: " . $pagina . $separador . "status=" . $codigo);
    exit;
}

function pegar($chave)
{
    $valor = $_POST[$chave] ?? "";
    return is_string($valor) ? trim($valor) : "";
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    voltar("method");
}
