<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";
exigirPerfil([]);

if($_SESSION["usuario"]["perfil"]=="CLIENTE"){
    header("Location: " . BASE_URL . "/pages/errors/404.php");
}


$equipamento = [
    'nome' => 'Não Encontrado',
    'marca' => '',
    'categoria' => '',
    'modelo' => ''

];

$id = $_GET['id'] ?? null;

if ($id !== null) {
    $repository = new EquipamentoRepository();
    if(!$repository){
        header("Location: " . BASE_URL . "/pages/errors/500.php");
    }

    $resultado = $repository->buscarPorId($id);

    if ($resultado) {
        $equipamento = $resultado;
    }else{
        header("Location: " . BASE_URL . "/pages/errors/404.php");

    }
}
$titulo = $equipamento['nome'];
$cssExtra = [
    "equipamento.css",
];



require_once __DIR__ . "/../../includes/header.php";
?>


<div class="cabecalho-pagina">
    <div>
        <p class="etiqueta">Sua obra, em movimento</p>
        <h1><?= htmlspecialchars($equipamento['nome']) ?></h1>

        <?php if (!empty($equipamento['id_equipamento'])): ?>
            <p class="subtitulo">
                <?= htmlspecialchars($equipamento['categoria']) ?> •
                <?= htmlspecialchars($equipamento['marca']) ?> •
                <?= htmlspecialchars($equipamento['modelo']) ?></p>
        <?php endif; ?>
    </div>
    <a href="#" class="btn-voltar" onclick="history.back(); return false;">Voltar ao catálogo</a>
</div>
<?php if (!empty($equipamento['id_equipamento'])): ?>

<?php else: ?>
    <div class="container">
        <div class="erro">
            <h3>404</h3>
            <img src="<?= BASE_URL ?>/assets/imgs/b.png" alt="">
        </div>

    </div>

<?php endif; ?>

    <?php require_once __DIR__ . "/../../includes/footer.php"; ?>