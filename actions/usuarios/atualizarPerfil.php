<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/csrf.php";
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../repositories/ClienteRepository.php";

function pegar($chave)
{
    $retorno = $_POST[$chave] ?? "";
    return is_string($retorno) ? trim($retorno) : "";
}

function voltar($pagina, $status, $sufixoId)
{
    $url = BASE_URL . "/pages/user/" . $pagina . "?status=" . $status . $sufixoId;
    header("Location: " . $url);
    exit;
}

$perfil = $_SESSION["usuario"]["perfil"];
$ehAdmin = $perfil === "ADMIN" || $perfil === "SUPER-ADMIN";
$idLogado = (int) $_SESSION["usuario"]["id"];

// só admin pode escolher qual usuário editar
$id = $idLogado;
if ($ehAdmin && pegar("id") !== "") {
    $id = (int) pegar("id");
}

$sufixoId = $id !== $idLogado ? "&id=" . $id : "";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    voltar("editarPerfil.php", "method", $sufixoId);
}

if (!csrfValidar()) {
    voltar("editarPerfil.php", "token", $sufixoId);
}

$dados = [];
foreach (["nome", "email", "cpf_cnpj", "telefone", "cep", "endereco", "cidade", "estado"] as $campo) {
    $dados[$campo] = pegar($campo);
}

// tira a pontuação antes de validar (o CNPJ novo pode ter letras)
$dados["cpf_cnpj"] = strtoupper(preg_replace('/[.\-\/\s]/', '', $dados["cpf_cnpj"]));
$dados["cep"] = preg_replace('/\D/', '', $dados["cep"]);
$dados["estado"] = strtoupper($dados["estado"]);

// guarda o que foi digitado, para não perder se der erro
$_SESSION["form_perfil"] = ["id" => $id, "dados" => $dados];

if ($dados["nome"] === "" || $dados["email"] === "" || $dados["cpf_cnpj"] === "" || $dados["telefone"] === "") {
    voltar("editarPerfil.php", "campos", $sufixoId);
}

if (!filter_var($dados["email"], FILTER_VALIDATE_EMAIL)) {
    voltar("editarPerfil.php", "email", $sufixoId);
}

if (!preg_match('/^(\d{11}|[A-Z0-9]{12}\d{2})$/', $dados["cpf_cnpj"])) {
    voltar("editarPerfil.php", "documento", $sufixoId);
}

if ($dados["cep"] !== "" && strlen($dados["cep"]) !== 8) {
    voltar("editarPerfil.php", "cep", $sufixoId);
}

if ($dados["estado"] !== "" && !preg_match('/^[A-Z]{2}$/', $dados["estado"])) {
    voltar("editarPerfil.php", "estado", $sufixoId);
}

try {
    $repository = new ClienteRepository();

    if (!$repository->pegarDadosPorIdUsuario($id)) {
        voltar("editarPerfil.php", "usuario", $sufixoId);
    }

    $repository->atualizar(
        $id,
        $dados["nome"],
        $dados["email"],
        $dados["cpf_cnpj"],
        $dados["telefone"],
        $dados["cep"],
        $dados["endereco"],
        $dados["cidade"],
        $dados["estado"]
    );
} catch (PDOException $e) {
    error_log("Erro ao atualizar perfil: " . $e->getMessage());
    voltar("editarPerfil.php", "banco", $sufixoId);
}

unset($_SESSION["form_perfil"]);
voltar("perfil.php", "sucesso", $sufixoId);