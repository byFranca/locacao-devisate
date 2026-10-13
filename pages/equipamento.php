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
    $imagens= $repository->buscarImagens($id);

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
            <p class="subtitulo">
                <?= htmlspecialchars($equipamento['categoria']) ?> •
                <?= htmlspecialchars($equipamento['marca']) ?> •
                <?= htmlspecialchars($equipamento['modelo']) ?>
            </p>
    </div>
    <a href="#" class="btn-voltar" onclick="history.back(); return false;">Voltar ao catálogo</a>
</div>

    <div class="container">
        <div class="column">
            <div class="card">
                <?php if(empty($imagens[0]['id_imagem'])): ?>
                <form action="salvarFoto.php" method="post" enctype="multipart/form-data">
                    <input type="file" name="imagem" id="imagem" accept="image/*" class="">
                    <input type="hidden" name="id" value="<?= $id?>">
                    <img src="" id="foto">
                    <button type="submit" class="botao">Adicionar</button>
                </form>
                <?php else: ?>
                <img src="<?= $imagens[0]['caminho'] ?>" alt="">
                <?php endif; ?>
            </div>
            <div class="card">
            <h2>Sobre o equipamento</h2>
            <p><?= htmlspecialchars($equipamento['descricao']) ?></p>
            </div>
            <div class="card">
                <h2>Ficha técnica</h2>
                <ul>
                    <li>Categoria / <?= htmlspecialchars($equipamento['categoria']) ?></li>
                    <li>Marca / modelo / <?= htmlspecialchars($equipamento['marca']) ?>/<?= htmlspecialchars($equipamento['modelo']) ?></li>
                    <?php if (!empty($equipamento['capacidade_litros'])): ?><li>Capacidade / <?= htmlspecialchars($equipamento['capacidade_litros']) ?></li><?php endif; ?>
                    <li>Motor / <?= htmlspecialchars($equipamento['motor'])  ?></li>
                </ul>

            </div>
        </div>
        <div class="column">
            <div class="card">
                <h2>Pronto para sua obra</h2>
                <p class="disponivel" style="color: <?= $cor ?>">● <?= $dipon  ?></p>

            </div>
            <div class="dica">
                <h4>Reserve com antecedência</h4>
                <p>A disponibilidade no período será confirmada após a análise da solicitação.</p>
            </div>
            <div class="card">
                <h2>O que está incluído</h2>

                <ul>
                    <li>✓ Equipamento testado na retirada</li>
                    <li>✓ Orientação de operação</li>
                    <li>✓ Suporte técnico durante a locação</li>
                    <li>✓ Checklist de entrega e devolução</li>
                </ul>
            </div>
        </div>
    </div>

<script src="<?= BASE_URL ?>/assets/js/foto.js"></script>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>