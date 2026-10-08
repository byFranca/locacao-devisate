<?php
session_start();
require_once __DIR__ . "/../repositories/UsuarioRepository.php";
require_once __DIR__ . "/../config/app.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ". BASE_URL . "/pages/login.php");
    exit;
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["senha"] ?? "";

if ($email === "" || $password === "") {
    header("Location:". BASE_URL . "/pages/login.php");
    exit;
}

$rp = new UsuarioRepository();
$user = $rp->buscarPorEmail($email);

if ($user == false || password_verify($password, $user["senha"])) {
    header("Location: ". BASE_URL . "/pages/login.php");
    exit;
}

$_SESSION["usuario"] = [
    "id"     => $user["id_usuario"],
    "nome"   => $user["nome"],
    "perfil" => $user["perfil"],
];

header("Location: ". BASE_URL . "/pages/home.php");
exit;