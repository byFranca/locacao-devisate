<?php

require_once __DIR__ . "/../config/conexao.php";
require_once __DIR__ . "/../repositories/clienteRepository.php";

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

$user = $rp->login($email, $password);

if ($user === false) {
    header("Location: ../pages/login.php");
    exit;
}

header("Location: ../pages/home.php");
exit;
