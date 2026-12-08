<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../repositories/LocacoesRepository.php";

exigirPerfil(["ADMIN", "SUPER-ADMIN", "GERENTE"]);

$titulo = "Locações";
$cssExtra = ["categoria.css", "promocoes.css", "manutencoes.css"];
$headerAtivo = "locacoes";
$ehAdmin = true;

$mensagemStatus = [
    "sucesso" => "Locação atualizada com sucesso!",
    "invalida" => "Essa ação não é permitida para essa locação.",
    "banco" => "Nao foi possivel realizar a ação. Tente novamente em alguns instantes"
];
$mensagem = $_GET["status"] ?? "";

$repository = new LocacoesRepository();
$locacoes = $repository->listar();

require_once __DIR__ . "/../../includes/header.php";
?>

<?php if ($mensagem !== ""): ?>
    <p class="mensagem <?= $mensagem === "sucesso" ? "acerto" : "erro" ?>">
        <?= htmlspecialchars($mensagemStatus[$mensagem] ?? "Ocorreu um erro inesperado") ?>
    </p>
<?php endif; ?>

<div class="pagina-categorias">
    <header class="categorias-header">
        <div class="categorias-titulo">
            <span class="etiqueta">Locações</span>
            <h1>Locações</h1>
            <p>Aprove pedidos e registre as devoluções.</p>
        </div>
    </header>

    <?php require __DIR__ . "/../../includes/listaLocacoes.php"; ?>
</div>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>
