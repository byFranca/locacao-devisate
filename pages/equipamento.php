<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../repositories/EquipamentoRepository.php";
exigirPerfil([]);


$equipamento = [
    'nome' => 'Não Encontrado',
    'marca' => '',
    'categoria' => '',
    'modelo' => ''

];

$id = $_GET['id'] ?? null;

if ($id !== null) {
    $repository = new EquipamentoRepository();
    if (!$repository) {
        header("Location: " . BASE_URL . "/pages/errors/500.php");
    }

    $resultado = $repository->buscarPorId($id);

    if ($resultado) {
        $equipamento = $resultado;
    } else {
        header("Location: " . BASE_URL . "/pages/errors/404.php");
    }
}
$titulo = $equipamento['nome'];
$cssExtra = [
    "equipamento.css",
];

if ($equipamento['quantidade_total'] > 0) {
    $dipon = 'Disponível';
    $cor = '#71C7A4';
} else {
    $dipon = 'Indisponível';
    $cor = '#c77171';
}

require_once __DIR__ . "/../includes/header.php";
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
    <div class="container">
        <div class="left">
            <div class="card">

            </div>
            <div class="info">

            </div>
            <div class="ficha">
                <h2>Ficha técnica</h2>
                <ul>
                    <li>Categoria / <?= htmlspecialchars($equipamento['categoria']) ?></li>
                    <li>Marca / modelo / <?= htmlspecialchars($equipamento['marca']) ?>/<?= htmlspecialchars($equipamento['modelo'])?></li>
                    <?php if(!empty($equipamento['capacidade_litros'])):?><li>Capacidade / <?= htmlspecialchars($equipamento['capacidade_litros']) ?></li><?php endif;?>
                    <li>Motor / <?= htmlspecialchars($equipamento['motor'])  ?></li>
                </ul>

            </div>
        </div>
        <div class="right">
            <div class="solicitar">
                <h2>Pronto para sua obra</h2>
                <p class="disponivel" style="color: <?= $cor ?>">● <?= $dipon  ?></p>

            </div>
            <div class="dica">
                <h4>Reserve com antecedência</h4>
                <p>A disponibilidade no período será confirmada após a análise da solicitação.</p>
            </div>
            <div class="incluido">
                <h2>O que está incluído</h2>

                <p>✓ Equipamento testado na retirada</p>
                <p>✓ Orientação de operação</p>
                <p>✓ Suporte técnico durante a locação</p>
                <p>✓ Checklist de entrega e devolução</p>

            </div>
        </div>
    </div>

<?php else: ?>
    <div class="container">
        <div class="erro">
            <h3>404</h3>
            <img src="<?= BASE_URL ?>/assets/imgs/b.png" alt="">
        </div>

    </div>

<?php endif; ?>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>