<?php
require_once __DIR__ . "/../includes/auth.php";
header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION["usuario"]["id"])) {
    http_response_code(401);
    echo json_encode(["erro" => "Não autenticado"]);
    exit;
}

$cargo = $_SESSION["usuario"]["perfil"] ?? "";

if ($cargo === "SUPER-ADMIN" || $cargo === "ADMIN" || $cargo === "GERENTE") {
    require __DIR__ . "/graficos/admin.php";
} else {
    require __DIR__ . "/graficos/usuario.php";
}
$dados["perfil"] = ($cargo === "SUPER-ADMIN" || $cargo === "ADMIN" || $cargo === "GERENTE") ? "ADMIN" : "CLIENTE";

echo json_encode($dados);