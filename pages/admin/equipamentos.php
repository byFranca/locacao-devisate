<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";
require_once __DIR__ . "/../../repositories/MarcaRepository.php";
require_once __DIR__ . "/../../repositories/CategoriaRepository.php";
exigirPerfil(["ADMIN", "SUPER-ADMIN"]);

$titulo = "Equipamentos";
$cssExtra = [
    "usuarios.css",
];

$filtro = [
    "busca" => $_GET["busca"] ?? "",
    "categoria" => $_GET["categoria"] ?? "",
    "marca" => $_GET["marca"] ?? "",
    "ativo" => $_GET["ativo"] ?? "",
];


$marcaRepository = new MarcaRepository();
$categoriaRepository = new CategoriaRepository();
$equipamentoRepository = new EquipamentoRepository();

$marcas = $marcaRepository->buscarTodas();
$categorias = $categoriaRepository->buscarTodas();

$getBusca = $_GET["busca"] ?? "";
$getCategoria = $_GET["categoria"] ?? "";
$getMarca = $_GET["marca"] ?? "";
$getAtivo = $_GET["ativo"] ?? "";

$equipamentos = $equipamentoRepository->filtrarAdm($filtro);
$dados = $equipamentoRepository->pegarDados();


require_once __DIR__ . "/../../includes/header.php";
?>

<div class="cabecalho-pagina">
    <div>
        <p class="etiqueta">Gestão de equipamentos</p>
        <h1>Equipamentos</h1>
        <p class="subtitulo">Cadastre modelos, preços e especificações. A disponibilidade é integrada à operação.</p>
    </div>

    <div class="cabecalho-acoes">
        <a href="#" class="botao botao-secundario">Exportar lista</a>
        <a href="<?= BASE_URL ?>/pages/equipamento_novo.php" class="botao">
            <svg class="icone" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 5v14M5 12h14" />
            </svg>
            Adicionar equipamento
        </a>
    </div>
</div>

<!-- ========== Cartões de resumo ========== -->
<section class="cartoes-resumo">

    <article class="cartao">
        <p class="cartao-titulo">Unidades totais</p>
        <p class="cartao-numero"><?= $dados["total_equipamentos"] ?></p>
        <p class="cartao-nota"><?= count($categorias) ?> categorias • <?= count($marcas) ?> marcas</p>
    </article>

    <article class="cartao">
        <p class="cartao-titulo">Unidades disponiveis</p>
        <p class="cartao-numero"><?= $dados["total_ativos"] ?></p>
    </article>

    <article class="cartao atraso">
        <p class="cartao-titulo">Promoções ativas</p>
        <p class="cartao-numero"><?= $dados["total_em_promocao"] ?></p>
    </article>

</section>

<!-- ========== Busca e filtros (GET) ========== -->
<form action="<?= BASE_URL ?>/pages/admin/equipamentos.php" method="GET" class="barra-filtros">

    <div class="busca">
        <svg class="icone" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path d="M20 20l-4-4" />
        </svg>
        <input type="search" name="busca" placeholder="Buscar nome, código ou modelo" aria-label="Buscar equipamento" value="<?= htmlspecialchars($getBusca) ?>">
    </div>

    <select name="categoria" class="seletor" aria-label="Categoria" onchange="this.form.submit()">
        <option value="">Todas as categorias</option>
        <?php if ($categorias):
            foreach ($categorias as $categoria): ?>
                <option value="<?= htmlspecialchars($categoria["id_categoria"]) ?>" <?= $getCategoria == $categoria["id_categoria"] ? "selected" : "" ?>><?= $categoria["nome"] ?></option>

        <?php endforeach;
        endif; ?>
    </select>

    <select name="marca" class="seletor" aria-label="Marca" onchange="this.form.submit()">
        <option value="">Todas as marcas</option>
        <?php if ($marcas):
            foreach ($marcas as $marca): ?>
                <option value="<?= htmlspecialchars($marca["id_marca"]) ?>" <?= $getMarca == $marca["id_marca"] ? "selected" : "" ?>><?= $marca["nome"] ?></option>
        <?php endforeach;
        endif; ?>
    </select>

    <select name="ativo" class="seletor" aria-label="Situação" onchange="this.form.submit()">
        <option value="">Todos</option>
        <option value="1" <?= $getAtivo == "1" ? "selected" : "" ?>>Ativos</option>
        <option value="0" <?= $getAtivo == "0" ? "selected" : "" ?>>Inativos</option>
    </select>

</form>

<!-- ========== Tabela ========== -->
<section class="tabela-card">
    <div class="tabela-rodape">
        <span><?= count($equipamentos) ?> Equipamentos encontrados</span>
    </div>
    <?php if (empty($equipamentos)): ?>
        <p class="sem-resultados">Nenhum equipamento encontrado.</p>
    <?php else: ?>
        <div class="tabela-rolagem">
            <table class="tabela">

                <thead>
                    <tr>
                        <th scope="col">Equipamento</th>
                        <th scope="col">Categoria</th>
                        <th scope="col">Marca / modelo</th>
                        <th scope="col">Preço por dia</th>
                        <th scope="col">Total</th>
                        <th scope="col">Disponível</th>
                        <th scope="col">Status</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    foreach ($equipamentos as $equipamento):
                        $imagemUrl = !is_null($equipamento["imagem"]) ? $equipamento["imagem"] : BASE_URL . "/assets/imgs/b.png";
                        $estaEmPromocao = is_null($equipamento["preco_promocao"]) ? false : true;
                        $disponivel = $equipamento["disponivel"] > 0 ? true : false;
                        $estaAtivo = $equipamento["ativo"] == "1" ? true : false;
                        $linkDetalhes =  BASE_URL . "/pages/user/equipamento.php?id=" . (int) $equipamento["id_equipamento"];
                    ?>


                        <tr>
                            <td data-label="equipamento">
                                <div class="equip-info">
                                    <img class="equip-foto" src="<?= htmlspecialchars($imagemUrl) ?>" alt="<?= $equipamento["nome"] ?>">
                                    <div>
                                        <strong class="cliente-nome"><?= $equipamento["nome"] ?></strong>
                                        <span class="equip-codigo"><?= $equipamento["id_equipamento"] ?></span>
                                    </div>
                                </div>
                            </td>
                            <td data-label="categoria"><?= $equipamento["categoria"] ?></td>
                            <td data-label="marca">
                                <div>
                                    <span class="marca-nome"><?= $equipamento["marca"] ?></span>
                                    <span class="marca-modelo"><?= $equipamento["modelo"] ?></span>
                                </div>
                            </td>
                            <td data-label="preço/dia">
                                <?php if ($estaEmPromocao): ?>
                                    <div>
                                        <span class="preco promo">R$ <?= $equipamento["preco_promocao"] ?></span>
                                        <span class="preco-antigo">Promo • de R$ <?= $equipamento["preco"] ?></span>
                                    </div>
                                <?php else: ?>
                                    <span class="preco">R$ <?= $equipamento["preco"] ?></span>
                                <?php endif; ?>
                            </td>
                            <td data-label="total"><?= $equipamento["total"] ?></td>
                            <td data-label="disponível"><span class="disponivel <?= $disponivel ? "ok" : "zero" ?>"><?= $equipamento["disponivel"] ?></span></td>
                            <td data-label="status"><span class="status <?= $estaAtivo ? "ativo" : "inativo" ?>"><?= $estaAtivo ? "ativo" : "inativo" ?></span></td>
                            <td data-label="acoes" class="acoes">
                                <a href="<?= BASE_URL ?>/pages/equipamento_editar.php?id=1">Editar</a>
                                <a href="<?= $linkDetalhes ?>">Detalhes
                                    <svg class="icone pequeno" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M7 17L17 7M8 7h9v9" />
                                    </svg>
                                </a>
                            </td>
                        </tr>

                <?php endforeach;
                endif; ?>



                </tbody>

            </table>
        </div>



</section>

<?php
require_once __DIR__ . "/../../includes/footer.php";
?>