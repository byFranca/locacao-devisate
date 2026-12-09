<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/csrf.php";
require_once __DIR__ . "/../../repositories/UsuarioRepository.php";
require_once __DIR__ . "/../../repositories/ClienteRepository.php";

$perfil = $_SESSION["usuario"]["perfil"];

$ehAdmin = $perfil == "ADMIN" || $perfil == "SUPER-ADMIN";
$ehSuperAdmin = $perfil == "SUPER-ADMIN";
$id = ($ehAdmin ? (isset($_GET["id"]) ? $_GET["id"] : $_SESSION["usuario"]["id"]) : $_SESSION["usuario"]["id"]);



$idParaBotao = ($ehAdmin && $id != $_SESSION["usuario"]["id"] ? "?id=$id" : "");

$repository = new ClienteRepository();
$user = $repository->pegarDadosPorIdUsuario($id);
if (!$user) {
    require_once __DIR__ . "/../errors/404.php";
    exit;
}


$podeEditar = (
    $ehSuperAdmin ||
    ($ehAdmin && $user["perfil"] != "SUPER-ADMIN") ||
    ($perfil == "CLIENTE" && $id == $_SESSION["usuario"]["id"])
);
$infoUser = [
    "id_cliente" => $user["id_cliente"],
    "id_usuario" => $user["id_usuario"],
    "nome" => $user["nome"],
    "email" => $user["email"],
    "perfil" => $user["perfil"],
    "ativo" => $user["ativo"],
    "status" => ($user["ativo"] ?? 1) == 1 ? "Ativo" : "Inativo",
    "cpf_cnpj" => $user["cpf_cnpj"],
    "telefone" => $user["telefone"],
    "cep" => $user["cep"] ?? "",
    "endereco" => $user["endereco"],
    "cidade" => $user["cidade"],
    "estado" => $user["estado"],
    "data_cadastro" => $user["data_cadastro"]
];

$nomeCompleto = trim($infoUser["nome"]);
$palavras = array_filter(explode(" ", $nomeCompleto));
$iniciais = "";

if (count($palavras) > 0) {
    $iniciais = mb_substr(reset($palavras), 0, 1, "UTF-8");
    if (count($palavras) > 1) {
        $iniciais .= mb_substr(end($palavras), 0, 1, "UTF-8");
    }
}
$iniciais = mb_strtoupper($iniciais, "UTF-8");

$cssExtra = [
    "equipamento.css",
    "perfil.css"
];

require_once __DIR__ . "/../../includes/header.php";
?>

<div class="cabecalho-pagina">
    <div>
        <p class="etiqueta">Sua obra, em movimento</p>
        <h1>Meu perfil</h1>
        <p class="subtitulo">Seus dados de cadastro, contato e preferências em um só lugar.</p>
    </div>
    <?php if ($podeEditar): ?>
        <a href="<?= BASE_URL ?>/pages/user/editarPerfil.php<?= $idParaBotao ?>" class="botao-secundario btn-voltar">Editar perfil</a>
    <?php endif; ?>
</div>

<?php if (($_GET["status"] ?? "") === "sucesso"): ?>
    <p>Perfil atualizado com sucesso!</p>
<?php endif; ?>

<div class="container">
    <div class="column">
        <div class="card card-perfil">
            <div class="avatar-iniciais">
                <?= htmlspecialchars($iniciais) ?>
            </div>
            <h2><?= htmlspecialchars($palavras[0]) ?></h2>
            <h6 class="atividade">• <?= htmlspecialchars($infoUser["status"]) ?></h6>
            <h6>Cliente desde <?= htmlspecialchars($infoUser["data_cadastro"]) ?></h6>
        </div>
    </div>
    <div class="column">
        <div class="card">
            <h3>Dados cadastrais</h3>
            <ul>
                <li>Nome completo: <?= htmlspecialchars($nomeCompleto) ?></li>
                <li>CPF/CNPJ: <?= htmlspecialchars($infoUser["cpf_cnpj"]) ?></li>
                <li>Email: <?= htmlspecialchars($infoUser["email"]) ?></li>
                <li>Telefone: <?= htmlspecialchars($infoUser["telefone"]) ?></li>
            </ul>
        </div>
        <div class="card">
            <h3>Endereço cadastrado</h3>
            <ul>
                <li>Endereço: <?= htmlspecialchars($infoUser["endereco"]) ?></li>
                <li>Cidade: <?= htmlspecialchars($infoUser["cidade"]) ?></li>
                <li>Estado: <?= htmlspecialchars($infoUser["estado"]) ?></li>
                <li>CEP: <?= htmlspecialchars($infoUser["cep"]) ?></li>
            </ul>
        </div>
    </div>
</div>



<?php require_once __DIR__ . "/../../includes/footer.php"; ?>