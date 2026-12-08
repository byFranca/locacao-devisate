<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/csrf.php";
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";

$status = [
    "sucesso"          => "Imagem salva com êxito!",
    "apagarSucesso"    => "Imagem apagada com sucesso",
    "idError"          => "ID invalido",
    "apagarErro"       => "Ocorreu um ero inesperado. Tente mais tarde.",
    "noImage"          => "Insira uma imagem para ser armazenada!",
    "uploadFalhou"     => "Não foi possível enviar a imagem. Tente novamente em instantes.",
    "hospedagemFalhou" => "O serviço de imagens não aceitou o arquivo, tente outra imagem."
];

$mensagem = $_GET["status"] ?? "";
$textoMensagem = $status[$mensagem] ?? null;

$id = $_GET["id"] ?? null;

$repository = new EquipamentoRepository();
$equipamento = $id ? $repository->buscarPorId($id) : false;
//ryan, aqui ele ve se existe um equipamento com o id da url
//se nao tiver ele retorna false


if (!$equipamento) {
    header("Location:" . BASE_URL . "/pages/errors/404.php");
    exit;
}

$imagens = $repository->buscarImagens($id);
$imagemPrincipal = $imagens[0] ?? null;


$perfil = $_SESSION["usuario"]["perfil"];
$podeEditar = in_array($perfil, ["ADMIN", "GERENTE", "SUPER-ADMIN"], true);
$mostrarFormulario = $podeEditar && !$imagemPrincipal;
$link = BASE_URL . "/pages/admin/gerenciarEquipamento.php?id=". $id;

//ele só vai mostrar o formulario de enviar imagem se o cara for gerente ou adm
// e tbm se o equipamento nao tiver uma imagem


$disponivel = (int) $equipamento["disponivel"] > 0;

// só para a exibição do preço
$emPromocao = $equipamento["preco_promocao"] !== null && $equipamento["preco_promocao"] < $equipamento["preco_dia"];
$precoAtual = $emPromocao ? $equipamento["preco_promocao"] : $equipamento["preco_dia"];
$percentualPromocao = $emPromocao ? round((1 - $equipamento["preco_promocao"] / $equipamento["preco_dia"]) * 100) : 0;

// subtítulo sem "•"
$subtitulo = implode(" • ", array_filter([
    $equipamento["categoria"],
    $equipamento["marca"],
    $equipamento["modelo"],
]));


$ficha = [
    "Categoria"             => $equipamento["categoria"],
    "Marca"                 => $equipamento["marca"],
    "Modelo"                => $equipamento["modelo"],
    "Capacidade"            => !empty($equipamento["capacidade_litros"]) ? $equipamento["capacidade_litros"] . " L" : null,
    "Motor"                 => $equipamento["motor"],
    $equipamento["total"] . " Unidades"      => $equipamento["disponivel"] . " disponivel(is)"
];

$ficha = array_filter($ficha, fn($valor) => $valor !== null && $valor !== "");

$titulo = $equipamento["nome"];

$cssExtra = [
    "equipamento.css",
];

$headerAtivo = "catalogo";

require_once __DIR__ . "/../../includes/header.php";
?>

<?php if ($textoMensagem !== null): ?>
    <p class="mensagem <?= $mensagem === "sucesso" || $mensagem === "apagarSucesso" ? "acerto" : "errado" ?>"><?= htmlspecialchars($textoMensagem) ?></p>
<?php endif; ?>

<div class="cabecalho-pagina">
    <div>
        <p class="etiqueta">Sua obra, em movimento</p>
        <h1><?= htmlspecialchars($equipamento["nome"]) ?></h1>
        <p class="subtitulo"><?= htmlspecialchars($subtitulo) ?></p>
    </div>
    <?php if($perfil == "ADMIN" || $perfil == "SUPER-ADMIN"): ?>
        <a href="<?= $link?>" class="botao-secundario btn-voltar">Editar</a>
    <?php endif;?> 
    <a href="<?= BASE_URL ?>/pages/user/catalogo.php" class="btn-voltar">Voltar ao catálogo</a>
</div>

<div class="container">

    <!-- ========== Coluna da esquerda ========== -->
    <div class="column">

        <div class="card card-foto">
            <div class="foto">
                <?php if ($imagemPrincipal): ?>
                    <img loading="lazy" src="<?= htmlspecialchars($imagemPrincipal["caminho"]) ?>" alt="<?= htmlspecialchars($equipamento["nome"]) ?>">

                <?php elseif ($podeEditar): ?>
                    <form action="<?= BASE_URL ?>/actions/equipamentos/salvarFoto.php" method="post" enctype="multipart/form-data" class="form-foto">
                        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <div class="upload-info">
                            <h3>Adicionar foto</h3>
                            <p>Selecione uma imagem para representar este equipamento.</p>
                        </div>

                        <label for="imagem" class="upload-area">
                            <span class="upload-arquivo" id="nome-arquivo">
                                Nenhum arquivo selecionado
                            </span>
                        </label>
                        <input type="file" name="imagem" id="imagem" accept="image/jpeg, image/png, image/webp, image/jpg" required>

                        <div class="preview-container" id="preview-container">
                            <img src="" id="foto" alt="Pré-visualização da imagem">
                        </div>

                        <button type="submit" class="botao-upload">
                            Adicionar foto
                        </button>
                    </form>

                <?php else: ?>
                    <img src="<?= BASE_URL ?>/assets/imgs/b.png" alt="Equipamento sem imagem">
                <?php endif; ?>
            </div>

            <?php if ($imagemPrincipal && $podeEditar): ?>
                <div style="display:flex; justify-content:center; width:100%;">
                    <form action="<?= BASE_URL ?>/actions/equipamentos/apagarFoto.php" class="form-foto" method="POST">
                        <input type="hidden" name="idEquipamento" value="<?= $id ?>">
                        <button class="botao apagar" type="submit">Excluir foto</button>
                    </form>
                </div>
            <?php endif; ?>

        </div>

        <div class="card card-sobre">
            <h2>Sobre o equipamento</h2>

            <p><?= htmlspecialchars((string) $equipamento["descricao"]) ?></p>
        </div>

        <div class="card card-ficha">
            <h2>Ficha técnica</h2>
            <ul>
                <?php foreach ($ficha as $rotulo => $valor): ?>
                    <li><span class="rotulo"><?= htmlspecialchars($rotulo) ?></span> / <?= htmlspecialchars((string) $valor) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

    </div>

    <!-- ========== Coluna da direita ========== -->
    <div class="column">

        <div class="card card-preco">
            <h2>Pronto para sua obra</h2>
            <p class="disponivel <?= $disponivel ? "disponivel" : "indisponivel" ?>">● <?= $disponivel ? "Disponível" : "Indisponível" ?></p>

            <div class="preco-box">
                <?php if ($emPromocao): ?>
                    <p class="preco-antigo"><?= htmlspecialchars($equipamento["preco_dia"]) ?> por dia</p>
                <?php endif; ?>

                <p class="preco-atual"><?= $precoAtual ?></p>

                <p class="preco-nota">
                    por dia / por unidade<?= $emPromocao ? " • promoção de " . $percentualPromocao . "%" : "" ?>
                </p>
            </div>

            <?php if ($disponivel): ?>
                <a href="<?= BASE_URL ?>/pages/user/solicitarLocacao.php?id=<?= (int) $id ?>" class="botao">
                    <svg class="icone" viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M16 3v4M8 3v4M3 11h18" />
                    </svg>
                    Solicitar locação
                </a>
            <?php else: ?>
                <span class="botao desativado" aria-disabled="true">Indisponível no momento</span>
            <?php endif; ?>
        </div>

        <div class="dica">
            <h4>Reserve com antecedência</h4>
            <p>A disponibilidade no período será confirmada após a análise da solicitação.</p>
        </div>

        <div class="card card-incluso">
            <h2>O que está incluído</h2>

            <ul>
                <li><span class="check">✓</span> Equipamento testado na retirada</li>
                <li><span class="check">✓</span> Orientação de operação</li>
                <li><span class="check">✓</span> Suporte técnico durante a locação</li>
                <li><span class="check">✓</span> Checklist de entrega e devolução</li>
            </ul>
        </div>

    </div>
</div>

<?php if ($mostrarFormulario): ?>
    <script src="<?= BASE_URL ?>/assets/js/foto.js"></script>
<?php endif; ?>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>