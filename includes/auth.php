<?php
require_once __DIR__ . "/../config/app.php";

function exigirPerfil(array $perfisPermitidos): void
{
    if(empty($perfisPermitidos)){
        return;
    }

    if (!in_array($_SESSION["usuario"]["perfil"], $perfisPermitidos, true)) {
        http_response_code(403);
        require __DIR__ . "/../pages/errors/403.php";
        exit;
    }
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["usuario"])) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}
