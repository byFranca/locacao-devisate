<?php

require_once __DIR__ . "/../config/app.php";
require_once __DIR__ . "/../config/conexao.php";
require_once __DIR__ . "/../repositories/UsuarioRepository.php";
require_once __DIR__ . "/../repositories/ClienteRepository.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location:" . BASE_URL . "/pages/cadastro.php");
    exit;
}

function pegar($chave): string
{
    $valor =  $_POST[$chave] ?? "";
    return is_string($valor) ? $valor : "";
}


$nome = trim(pegar("primeiro_nome")) . " " . trim(pegar("ultimo_nome"));
$email = mb_strtolower(trim(pegar("email")));
$senha =  pegar("senha");
$confirmarSenha = pegar("confirmar_senha");
$cpf_cnpj =  preg_replace("/\D/", "", pegar("cpf_cnpj"));
$telefone =  pegar("telefone");
$endereco =  pegar("endereco_rua") . ", " .  pegar("endereco_numero");
$cidade =  pegar("cidade");
$estado =  mb_strtoupper(pegar("estado"));


if (
    $nome === "" || $email === "" ||
    $cpf_cnpj === "" || $senha === "" ||
    $telefone === "" || $endereco === "" ||
    $cidade === "" || $estado === ""
) {
    header("Location: " . BASE_URL . "/pages/cadastro.php?erro=vazio");
    exit;
}

if (strlen($senha) < 8) {
    header("Location: " . BASE_URL . "/pages/cadastro.php?erro=senha");
    exit;
}

if ($senha !== $confirmarSenha) {
    header("Location: " . BASE_URL . "/pages/cadastro.php?erro=confirma");
    exit;
}

if (strlen($cpf_cnpj) !== 11 && strlen($cpf_cnpj) !== 14) {
    header("Location: " . BASE_URL . "/pages/cadastro.php?erro=documento");
    exit;
}

$estados = [
    "AC",
    "AL",
    "AP",
    "AM",
    "BA",
    "CE",
    "DF",
    "ES",
    "GO",
    "MA",
    "MT",
    "MS",
    "MG",
    "PA",
    "PB",
    "PR",
    "PE",
    "PI",
    "RJ",
    "RN",
    "RS",
    "RO",
    "RR",
    "SC",
    "SP",
    "SE",
    "TO"
];

if ($estado !== "" && !in_array($estado, $estados)) {
    header("Location: " . BASE_URL . "/pages/cadastro.php?erro=vazio");
}

$pdo = Conexao::getInstancia();
$userRepo = new UsuarioRepository();
$clinteRepo = new ClienteRepository();

try {
    $pdo->beginTransaction();

    $idUsuario = $userRepo->criar($nome, $email, $senha);
    $clinteRepo->criar($idUsuario, $cpf_cnpj, $telefone, $endereco, $cidade, $estado);
    $pdo->commit();
    header("Location: " . BASE_URL . "/pages/login.php?cadastro=ok");
    exit;
} catch (PDOException $e) {
    $pdo->rollback();
    
    if($e->errorInfo[1] = 1062){
        header("Location: " . BASE_URL . "/pages/cadastro.php?erro=duplicado");
        exit;
    }
    header("Location: " . BASE_URL . "/pages/cadastro.php?erro=falha");
}
