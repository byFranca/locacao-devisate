<?php
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../repositories/LocacoesRepository.php";

exigirPerfil(["CLIENTE"]);

$pagina = $_SERVER["HTTP_REFERER"] ?? BASE_URL . "/pages/home.php";
$pagina = strtok($pagina, "?");

$id = filter_var($_POST["id_locacao"] ?? "", FILTER_VALIDATE_INT);

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !$id) {
    header("Location: " . $pagina . "?status=invalida");
    exit;
}

try {
    $repository = new LocacoesRepository();
    $ok = $repository->cancelarDoUsuario($id, $_SESSION["usuario"]["id"]);
    $status = $ok ? "sucesso" : "invalida";
} catch (PDOException $e) {
    error_log($e->getMessage());
    $status = "banco";
}

header("Location: " . $pagina . "?status=" . $status);
exit;
