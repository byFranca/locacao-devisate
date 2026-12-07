<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../repositories/CategoriaRepository.php";
require_once __DIR__ . "/../../repositories/MarcaRepository.php";
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";
exigirPerfil([]);

$titulo = "Catálogo de equipamentos";
$cssExtra = [
    "catalogo.css",
];


$filtro = [
    "busca" => $_GET["busca"] ?? "",
    "ordem" => $_GET["ordem"] ?? "",
    "categorias" => $_GET["categorias"] ?? "",
    "marca" => $_GET["marca"] ?? "",
    "preco_max" => $_GET["preco_max"] ?? "",
    "somente_disponiveis" => $_GET["somente_disponiveis"] ?? "",

];

if (!is_array($filtro["categorias"])) {
    $filtro["categorias"] = [];
}

$ordensPermitidas = [
    "id_equipamento",
    "maior_preco",
    "menor_preco",
    "nome",
];

if (!in_array($filtro["ordem"], $ordensPermitidas, true)) {
    $filtro["ordem"] = "id_produto";
}

$categoriaRepository = new CategoriaRepository();
$marcaRepository = new MarcaRepository();
$equipamentoRepository = new EquipamentoRepository();
$marcas = $marcaRepository->buscarTodas();
$categorias = $categoriaRepository->buscarTodas();
$equipamentos = $equipamentoRepository->filtrar($filtro);


require_once __DIR__ . "/../../includes/header.php";
?>

<div class="cabecalho-pagina">
    <div>
        <p class="etiqueta">Sua obra, em movimento</p>
        <h1>Catálogo de equipamentos <?php echo $usuario["nome"]; ?></h1>
        <p class="subtitulo">Equipamentos revisados e prontos para cada etapa da sua obra.</p>
    </div>
    <div class="botoes">
        <?php if ($perfil == 'ADMIN' || $perfil == "GERENTE" || $perfil == "SUPER-ADMIN"): ?>
            <a href="<?= BASE_URL ?>/pages/admin/promocoes.php" class="botao botao-secundario">Gerenciar promoções</a>
            <a href="<?= BASE_URL ?>/pages/admin/gerenciarEquipamento.php" class="botao">+ Adicionar Equipamento</a>
        <?php endif; ?>
    </div>
</div>

<!-- um formulário só (GET): busca, ordenação e filtros -->
<form action="catalogo.php" method="GET">

    <div class="barra-busca">
        <div class="busca">
            <svg class="icone" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path d="M20 20l-4-4" />
            </svg>
            <input type="search" name="busca" placeholder="Buscar equipamento, marca ou modelo" aria-label="Buscar equipamento">
        </div>

        <select name="ordem" class="ordenar" aria-label="Ordenar por">
            <option value="id_produto">Nenhum</option>
            <option value="menor_preco">Menor preço</option>
            <option value="maior_preco">Maior preço</option>
            <option value="nome">Nome (A–Z)</option>
        </select>
    </div>

    <div class="catalogo">

        <!-- ========== Filtros ========== -->
        <button class="botao-filtros-mobile" type="button">
            <svg class="icone"><!-- ícone de filtro --></svg>
            Filtros
        </button>
        <aside class="filtros">

            <h2>Refinar resultados</h2>

            <div>
                <p class="titulo-grupo">Categorias</p>

                <div class="lista-categorias">
                    <?php if ($categorias): ?>
                        <?php foreach ($categorias as $categoria): ?>
                            <label class="item-categoria">
                                <input
                                    type="checkbox"
                                    name="categorias[]"
                                    value="<?= (int) $categoria["id_categoria"] ?>"
                                    <?= in_array(
                                        (int) $categoria["id_categoria"],
                                        array_map("intval", $_GET["categorias"] ?? []),
                                        true
                                    ) ? "checked" : "" ?>>
                                <?= htmlspecialchars($categoria["nome"]) ?>
                            </label>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="filtro-campo">
                <label for="marca">Marca</label>
                <select id="marca" name="marca">
                    <option value="">Todas as marcas</option>
                    <?php

                    if ($marcas):
                        foreach ($marcas as $marca): ?>
                            <option value="<?= htmlspecialchars($marca["id_marca"]) ?>"><?= htmlspecialchars($marca["nome"]) ?> </option>
                    <?php endforeach;
                    endif; ?>
                </select>
            </div>

            <div class="filtro-campo">
                <label for="preco_max">Preço máximo / dia</label>
                <input type="number" id="preco_max" name="preco_max" inputmode="decimal" value="">
            </div>

            <label class="item-categoria">
                <input type="checkbox" name="somente_disponiveis" value="1">
                Somente disponíveis
            </label>

            <button type="submit" class="botao">Aplicar filtros</button>

            <a href="<?= BASE_URL ?>/pages/user/catalogo.php" class="botao-limpar">
                <svg class="icone" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                    <path d="M3 3v5h5" />
                </svg>
                Limpar filtros
            </a>

        </aside>

        <!-- ========== Resultados ========== -->
        <section class="resultados">

            <div class="resultados-topo">
                <span><strong><?= htmlspecialchars(count($equipamentos)) ?> </strong> equipamento(s) encontrado(s)</span>
                <span>Diárias por unidade</span>
            </div>

            <div class="lista-produtos">
                <?php if (empty($equipamentos)): ?>
                    <p class="sem-resultados">Nenhum equipamento encontrado.</p>
                <?php endif; ?>

                <!-- ===== CARD (repete para cada equipamento) ===== -->
                <?php if ($equipamentos):
                    foreach ($equipamentos as $equipamento):
                        $disponivel = $equipamento["disponivel"] > 0;
                        $emPromocao = !is_null($equipamento["preco_promocao"]);
                        $imagemUrl = ($equipamento["imagem"]) ? $equipamento["imagem"] : BASE_URL . "/assets/imgs/b.png";
                        $linkEquipamento = BASE_URL . "/pages/user/equipamento.php?id=" . (int) $equipamento["id_equipamento"];
                        // Ryan, vc pode mudar isso aqui dependendo de como voce for fazer a pagina de produto, blz?

                ?>


                        <article class="produto <?= ($disponivel) ? "" : "esgotado" ?> <?= ($perfil == "CLIENTE") ? "bloquear-click" : "" ?> <?= $emPromocao ? "promocao" : "" ?>">
                            <a href="<?= $linkEquipamento ?>" class="produto-foto">
                                <img loading="lazy" src="<?= $imagemUrl ?>" alt="<?= $equipamento["nome"] ?>">
                            </a>

                            <div class="produto-info">
                                <p class="produto-categoria"><?= $equipamento["categoria"] ?> • <?= $equipamento["marca"] ?></p>
                                <h2><?= htmlspecialchars($equipamento["nome"]) ?></h2>
                                <p class="produto-descricao"><?= htmlspecialchars($equipamento["descricao"]) ?></p>

                                <?php if (!is_null($equipamento["preco_promocao"])): ?>
                                    <p class="preco-antigo">R$ <?= htmlspecialchars($equipamento["preco_dia"]) ?></p> <!-- só aparece quando está em promoção -->
                                    <p class="preco">R$ <?= htmlspecialchars($equipamento["preco_promocao"]) ?></p>
                                <?php else: ?>
                                    <p class="preco">R$ <?= htmlspecialchars($equipamento["preco_dia"]) ?></p>
                                <?php endif; ?>

                                <p class="preco-detalhe">
                                    por dia / unidade
                                    <?php if ($equipamento["disponivel"] > 0): ?>
                                        <span class="status disponivel">Disponível</span>
                                </p>

                                <p class="estoque"><?= htmlspecialchars($equipamento["disponivel"]) ?> unidade(s) disponível(is)</p>
                            <?php else: ?>
                                <span class="status indisponivel">Indisponível</span>
                                </p>
                            <?php endif; ?>
                            <a href="<?= $linkEquipamento ?>" class="botao-ver">
                                <svg class="icone" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M7 17L17 7M8 7h9v9" />
                                </svg>
                                Ver equipamento
                            </a>
                            </div>
                        </article>

                <?php endforeach;
                endif; ?>
                <!-- ===== fim do card ===== -->

            </div>

        </section>

    </div>

</form>

<script>
    const btn = document.querySelector('.botao-filtros-mobile');
    const filtros = document.querySelector('.filtros');

    btn.addEventListener('click', () => {
        filtros.classList.toggle('aberto');
    });
</script>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>