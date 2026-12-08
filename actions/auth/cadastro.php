<?php

require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../config/conexao.php";
require_once __DIR__ . "/../../includes/csrf.php";
require_once __DIR__ . "/../../repositories/UsuarioRepository.php";
require_once __DIR__ . "/../../repositories/ClienteRepository.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . BASE_URL . "/pages/public/cadastro.php");
    exit;
}

function pegar($chave): string
{
    $valor = $_POST[$chave] ?? "";
    return is_string($valor) ? $valor : "";
}

function cpfValido(string $cpf): bool
{
    if (!preg_match('/^\d{11}$/', $cpf)) return false;
    if (preg_match('/^(\d)\1{10}$/', $cpf)) return false;

    for ($t = 9; $t < 11; $t++) {
        $soma = 0;
        for ($i = 0; $i < $t; $i++) {
            $soma += (int) $cpf[$i] * (($t + 1) - $i);
        }
        $digito = ((10 * $soma) % 11) % 10;
        if ((int) $cpf[$t] !== $digito) return false;
    }
    return true;
}

function cnpjValido(string $cnpj): bool
{
    if (!preg_match('/^\d{14}$/', $cnpj)) return false;
    if (preg_match('/^(\d)\1{13}$/', $cnpj)) return false;

    $pesos1 = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
    $pesos2 = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

    $soma = 0;
    foreach ($pesos1 as $i => $p) {
        $soma += (int) $cnpj[$i] * $p;
    }
    $d1 = $soma % 11;
    $d1 = $d1 < 2 ? 0 : 11 - $d1;
    if ((int) $cnpj[12] !== $d1) return false;

    $soma = 0;
    foreach ($pesos2 as $i => $p) {
        $soma += (int) $cnpj[$i] * $p;
    }
    $d2 = $soma % 11;
    $d2 = $d2 < 2 ? 0 : 11 - $d2;

    return (int) $cnpj[13] === $d2;
}

if (!csrfValidar()) {
    header("Location: " . BASE_URL . "/pages/public/cadastro.php?erro=csrf");
    exit;
}

$primeiroNome = trim(pegar("primeiro_nome"));
$ultimoNome   = trim(pegar("ultimo_nome"));
$nome         = $primeiroNome . " " . $ultimoNome;
$email        = mb_strtolower(trim(pegar("email")));
$senha        = pegar("senha");
$confirmarSenha = pegar("confirmar_senha");
$cpfCnpj      = preg_replace("/\D/", "", pegar("cpf_cnpj"));
$telefone     = trim(pegar("telefone"));
$cep = preg_replace("/\D/", "", pegar("cep"));
$endereco     = trim(pegar("endereco_rua")) . ", " . trim(pegar("endereco_numero"));
$cidade       = trim(pegar("cidade"));
$estado       = mb_strtoupper(pegar("estado"));

$estados = [
    "AC", "AL", "AP", "AM", "BA", "CE", "DF", "ES", "GO", "MA",
    "MT", "MS", "MG", "PA", "PB", "PR", "PE", "PI", "RJ", "RN",
    "RS", "RO", "RR", "SC", "SP", "SE", "TO"
];

if (
    $primeiroNome === "" || $ultimoNome === "" || $email === "" ||
    $cpfCnpj === "" || $senha === "" || $confirmarSenha === "" ||
    $telefone === "" || trim(pegar("endereco_rua")) === "" ||
    trim(pegar("endereco_numero")) === "" || $cidade === "" || $estado === ""
) {
    header("Location: " . BASE_URL . "/pages/public/cadastro.php?erro=vazio");
    exit;
}

if (mb_strlen($nome) > 120 || mb_strlen($endereco) > 200 || mb_strlen($email) > 120) {
    header("Location: " . BASE_URL . "/pages/public/cadastro.php?erro=vazio");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: " . BASE_URL . "/pages/public/cadastro.php?erro=email");
    exit;
}

if (mb_strlen($senha) < 8) {
    header("Location: " . BASE_URL . "/pages/public/cadastro.php?erro=senha");
    exit;
}

if ($senha !== $confirmarSenha) {
    header("Location: " . BASE_URL . "/pages/public/cadastro.php?erro=confirma");
    exit;
}

if (
    (strlen($cpfCnpj) !== 11 && strlen($cpfCnpj) !== 14) ||
    (strlen($cpfCnpj) === 11 && !cpfValido($cpfCnpj)) ||
    (strlen($cpfCnpj) === 14 && !cnpjValido($cpfCnpj))
) {
    header("Location: " . BASE_URL . "/pages/public/cadastro.php?erro=documento");
    exit;
}

if (!in_array($estado, $estados, true)) {
    header("Location: " . BASE_URL . "/pages/public/cadastro.php?erro=estado");
    exit;
}

$pdo = Conexao::getInstancia();
$usuarioRepo = new UsuarioRepository();
$clienteRepo = new ClienteRepository();

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

try {
    $pdo->beginTransaction();

    $idUsuario = $usuarioRepo->criar($nome, $email, $senhaHash);
    $clienteRepo->criar($idUsuario, $cpfCnpj, $telefone, $cep, $endereco, $cidade, $estado);

    $pdo->commit();
    header("Location: " . BASE_URL . "/pages/public/login.php?cadastro=ok");
    exit;
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Erro no cadastro: " . $e->getMessage());

    if ((int) $e->errorInfo[1] === 1062) {
        header("Location: " . BASE_URL . "/pages/public/cadastro.php?erro=duplicado");
        exit;
    }
    header("Location: " . BASE_URL . "/pages/public/cadastro.php?erro=falha");
    exit;
}
