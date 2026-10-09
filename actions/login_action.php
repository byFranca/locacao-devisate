<?php
session_start();
require_once __DIR__ . "/../config/app.php";
require_once __DIR__ . "/../repositories/UsuarioRepository.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . BASE_URL . "/pages/login.php");
    exit;
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["senha"] ?? "";

if ($email === "" || $password === "") {
    header("Location: " . BASE_URL . "/pages/login.php?erro=1");
    exit;
}

$rp = new UsuarioRepository();
$user = $rp->buscarPorEmail($email);

//!password_verify($password, $user["senha"]

if ($user === false || $password !== $user["senha"]) {
    header("Location: " . BASE_URL . "/pages/login.php?erro=1");
    exit;
}

session_regenerate_id(true);

$_SESSION["usuario"] = [
    "id"     => $user["id_usuario"],
    "nome"   => $user["nome"],
    "perfil" => $user["perfil"],
];

header("Location: " . BASE_URL . "/pages/home.php");
exit;