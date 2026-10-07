<?php
session_start();
require_once __DIR__ . "/../repositories/ClienteRepository.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/login.php");
    exit;
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["senha"] ?? "";

if ($email === "" || $password === "") {
    header("Location: ../pages/login.php");
    exit;
}

$rp = new ClienteRepository();
$user = $rp->buscarPorEmail($email);

if ($user == false || $password !== $user["senha"]) {
    header("Location: ../pages/login.php");
    exit;
}

$_SESSION["usuario"] = [
    "id"     => $user["id_usuario"],
    "nome"   => $user["nome"],
    "perfil" => $user["perfil"],
];

header("Location: ../pages/home.php");
exit;