<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../repositories/CategoriaRepository.php";

exigirPerfil(["ADMIN", "SUPER-ADMIN"]);

$titulo = "Categorias";
$cssExtra = [
    "categoria.css"
];

$mensagemStatus = [
    "sucesso" => "Categoria adicionada com sucesso!",
    "sucessoApagar" => "Categoria apagada com sucesso!",
    "method" => "Erro no metodo de envio",
    "campos" => "Preencha todos os campos antes de criar uma categoria!",
    "comEquipamentos" => "Essa categoria possui equipamentos vinculados!!",
    "vazio" => "passe um ID valido para apagar a categoria",
    "banco" => "Nao foi possivel realizar a ação. Tente novamente em alguns instantes"
];

$mensagem = $_GET["status"] ?? "";

$headerAtivo = "equipamentos.php";

$categoriaRepository = new CategoriaRepository();
$categorias = $categoriaRepository->buscarCards();

require_once __DIR__ . "/../../includes/header.php";
?>

<?php if ($mensagem !== ""): ?>
    <p class="mensagem <?= htmlspecialchars(str_contains($mensagem, "sucesso") ? "acerto" : "erro") ?>"><?= htmlspecialchars($mensagemStatus[$mensagem] ?? "Ocorreu um erro inesperado") ?></p>
<?php endif; ?>

<div class="pagina-categorias">

    <!-- CABEÇALHO -->
    <header class="categorias-header">

        <div class="categorias-titulo">
            <span class="etiqueta">Gestão de equipamentos</span>

            <h1>Categorias</h1>

            <p>
                Organize os equipamentos por categoria e mantenha o catálogo
                fácil de consultar.
            </p>
        </div>

        <div class="categorias-resumo">

            <div class="resumo-item">
                <strong>6</strong>
                <span>Categorias</span>
            </div>

            <div class="resumo-item">
                <strong>120</strong>
                <span>Equipamentos</span>
            </div>

        </div>

    </header>


    <!-- BARRA DE CONTROLE -->
    <div class="categorias-controle">

        <div class="busca-wrapper">
            <svg
                class="icone-busca"
                viewBox="0 0 24 24"
                aria-hidden="true">
                <circle cx="11" cy="11" r="6"></circle>
                <path d="m16 16 4 4"></path>
            </svg>

            <input
                type="search"
                id="busca-categoria"
                class="categorias-busca"
                placeholder="Buscar categoria..."
                aria-label="Buscar categoria">
        </div>

        <button
            type="button"
            class="botao-nova-categoria"
            id="abrir-modal-categoria">
            <span>+</span>
            Nova categoria
        </button>

    </div>


    <!-- LISTA -->
    <section class="categorias-conteudo">

        <div class="categorias-lista">

            <?php if ($categorias):
                foreach ($categorias as $categoria): ?>

                    <article class="categoria-card <?= $categoria["total_equipamentos"] == "0" ? "categoria-sem-equipamentos" : "" ?>">
                        <div class="categoria-card-topo">
                            <span class="categoria-id">
                                <?= htmlspecialchars($categoria["id_categoria"]) ?>
                            </span>
                            <span class="categoria-quantidade">
                                <strong><?= htmlspecialchars($categoria["total_equipamentos"]) ?></strong>
                                <span>Equipamentos</span>
                            </span>
                        </div>

                        <div class="categoria-card-conteudo">
                            <h2><?= htmlspecialchars($categoria["nome"]) ?></h2>
                            <p>
                                <?= htmlspecialchars($categoria["descricao"]) ?>
                            </p>
                        </div>

                        <div class="categoria-card-rodape">
                            <span class="categoria-status">
                                <span></span>
                                <?= $categoria["total_equipamentos"] == "0" ? "Sem equipamentos" : "Possui equipamentos" ?>
                            </span>
                            <div class="categoria-acoes">
                                <form action="<?= BASE_URL ?>/actions/excluirCategoria.php" method="POST">

                                    <input
                                        type="hidden"
                                        name="id_categoria"
                                        value="<?= $categoria['id_categoria'] ?>">

                                    <button
                                        type="submit"
                                        class="botao-acao perigo"
                                        <?= $categoria["total_equipamentos"] != "0" ? "disabled" : "" ?>
                                        title="Categoria com equipamentos vinculados">
                                        Excluir
                                    </button>

                                </form>
                            </div>
                        </div>

                    </article>
            <?php endforeach;
            endif; ?>


            <p
                class="categorias-vazio"
                id="categorias-vazio">
                Nenhuma categoria encontrada.
            </p>

        </div>


        <p class="categorias-aviso">
            Categorias com equipamentos vinculados não podem ser excluídas.
            Mova os equipamentos para outra categoria antes de remover.
        </p>

    </section>

</div>


<!-- MODAL NOVA CATEGORIA -->

<div
    class="modal-overlay"
    id="modal-categoria"
    aria-hidden="true">

    <div class="modal-categoria">

        <div class="modal-cabecalho">

            <div>
                <span class="etiqueta">Categorias</span>

                <h2>Nova categoria</h2>

                <p>
                    Cadastre uma categoria para organizar seus equipamentos.
                </p>
            </div>

            <button
                type="button"
                class="modal-fechar"
                id="fechar-modal-categoria"
                aria-label="Fechar">
                ×
            </button>

        </div>


        <form
            action="<?= BASE_URL ?>/actions/adicionarCategoria.php"
            method="POST">

            <label class="campo">
                <span>Nome *</span>

                <input
                    type="text"
                    name="nome"
                    maxlength="60"
                    placeholder="Ex.: Movimentação"
                    required>
            </label>


            <label class="campo">

                <span>Descrição</span>

                <textarea
                    name="descricao"
                    id="descricao-categoria"
                    rows="4"
                    maxlength="200"
                    placeholder="Descreva os equipamentos que pertencem a esta categoria."></textarea>

                <p class="contador">
                    <span id="contador-descricao">0</span>/200
                </p>

            </label>


            <div class="modal-botoes">

                <button
                    type="button"
                    class="botao-secundario"
                    id="cancelar-modal-categoria">
                    Cancelar
                </button>

                <button
                    type="submit"
                    class="botao">
                    Cadastrar categoria
                </button>

            </div>

        </form>

    </div>

</div>

<script src="<?= BASE_URL ?>/assets/js/categorias.js"></script>

<?php
require_once __DIR__ . "/../../includes/footer.php";
?>