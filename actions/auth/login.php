<?php
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../includes/csrf.php";
require_once __DIR__ . "/../../repositories/UsuarioRepository.php";

define("MAX_TENTATIVAS", 5);
define("BLOQUEIO_MINUTOS", 5);

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . BASE_URL . "/pages/public/login.php");
    exit;
}

if (!isset($_SESSION["login_tentativas"])) {
    $_SESSION["login_tentativas"] = 0;
}
if (!isset($_SESSION["login_bloqueio_ate"])) {
    $_SESSION["login_bloqueio_ate"] = 0;
}

if ($_SESSION["login_bloqueio_ate"] > time()) {
    header("Location: " . BASE_URL . "/pages/public/login.php?erro=bloqueado");
    exit;
}

if (!csrfValidar()) {
    header("Location: " . BASE_URL . "/pages/public/login.php?erro=csrf");
    exit;
}

$email = mb_strtolower(trim((string) ($_POST["email"] ?? "")));
$senha = (string) ($_POST["senha"] ?? "");

if ($email === "" || $senha === "") {
    header("Location: " . BASE_URL . "/pages/public/login.php?erro=vazio&email=" . urlencode($email));
    exit;
}

$repo = new UsuarioRepository();
$user = $repo->buscarPorEmail($email);

if ($user === false || !password_verify($senha, $user["senha"])) {
    $_SESSION["login_tentativas"]++;

    if ($_SESSION["login_tentativas"] >= MAX_TENTATIVAS) {
        $_SESSION["login_tentativas"] = 0;
        $_SESSION["login_bloqueio_ate"] = time() + (BLOQUEIO_MINUTOS * 60);
        header("Location: " . BASE_URL . "/pages/public/login.php?erro=bloqueado");
        exit;
    }

    header("Location: " . BASE_URL . "/pages/public/login.php?erro=1&email=" . urlencode($email));
    exit;
}

$_SESSION["login_tentativas"] = 0;
$_SESSION["login_bloqueio_ate"] = 0;
session_regenerate_id(true);

$_SESSION["usuario"] = [
    "id"     => (int) $user["id_usuario"],
    "nome"   => $user["nome"],
    "perfil" => $user["perfil"],
];
$_SESSION['mostrarAvisoDemo'] = true;

header("Location: " . BASE_URL . "/pages/user/home.php");
exit;
