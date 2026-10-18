<?php
require_once __DIR__ . "/../config/app.php";
require_once __DIR__ . "/../config/conexao.php";
require_once __DIR__ . "/../repositories/UsuarioRepository.php";
require_once __DIR__ . "/../includes/auth.php";
exigirPerfil(["ADMIN"]);
$perfisPermitidos = ["CLIENTE", "GERENTE", "ADMIN"];
$ativosPermitidos = ["0", "1"];

if($_SERVER["REQUEST_METHOD"] !== "POST"){
    header("Location: " . BASE_URL . "/pages/admin/usuarios.php");
}

function pegar($chave){
    $valor = $_POST[$chave] ?? "";
    return is_string($valor) ? $valor : "";
}

$idUsuario = pegar("id_usuario");
$perfilNovo = pegar("perfil");
$ativoNovo = pegar("ativo");

if($idUsuario == "" || $perfilNovo == "" || $ativoNovo == ""){
    header("Location: " . BASE_URL . "/pages/admin/usuarios.php");
    exit;
}

if (!in_array($perfilNovo, $perfisPermitidos, true)) {
    header("Location: " . BASE_URL . "/pages/admin/usuarios.php?erro=perfil");
    exit;
}

if (!in_array($ativoNovo, $ativosPermitidos, true)) {
    header("Location: " . BASE_URL . "/pages/admin/usuarios.php?erro=status");
    exit;
}

$usuarioRepository = new UsuarioRepository();
$usuarioRepository->alterarPerfil($idUsuario, $perfilNovo, $ativoNovo);

header("Location: " . BASE_URL . "/pages/admin/usuarios.php?mudar=ok");
exit;