<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/csrf.php";
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";

$id = $_GET["id"] ?? null;

$repository = new EquipamentoRepository();
$equipamento = $id ? $repository->buscarPorId($id) : false;

if($equipamento!= null){
    
}
$infoEqupamento= [];

$cssExtra = [
    "equipamento.css",
];

require_once __DIR__ . "/../../includes/header.php";
?>
<div class="cabecalho-pagina">
    <div>
        <p class="etiqueta">GESTÃO DE EQUIPAMENTOS</p>
        <h1><?= htmlspecialchars($equipamento["nome"]) ?></h1>
        <p class="subtitulo"><?= htmlspecialchars($subtitulo) ?></p>
    </div>
    <?php if($podeEditar): ?>
        <a href="<?= $link?>" class="botao-secundario btn-voltar">Editar</a>
    <?php endif;?>    
    <a href="<?= BASE_URL ?>/pages/user/catalogo.php" class="btn-voltar">Voltar ao catálogo</a>
</div>

<div class="container">

    </div>
