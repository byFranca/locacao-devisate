<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../repositories/MarcaRepository.php";

exigirPerfil(["ADMIN", "SUPER-ADMIN"]);

$titulo = "Marcas";

$cssExtra = [
    "categoria.css"
];

$mensagemStatus = [
    "sucesso" => "Marca adicionada com sucesso!",
    "sucessoApagar" => "Marca apagada com sucesso!",
    "method" => "Erro no metodo de envio",
    "campos" => "Preencha todos os campos antes de criar uma marca!",
    "comEquipamentos" => "Essa marca possui equipamentos vinculados!!",
    "vazio" => "passe um ID valido para apagar a marca",
    "banco" => "Nao foi possivel realizar a ação. Tente novamente em alguns instantes"
];

$mensagem = $_GET["status"] ?? "";

$headerAtivo = "equipamentos.php";

$marcaRepository = new MarcaRepository();
$marcas = $marcaRepository->buscarCards();

require_once __DIR__ . "/../../includes/header.php";
?>

<?php if ($mensagem !== ""): ?>
    <p class="mensagem <?= str_contains($mensagem, "sucesso") ? "acerto" : "erro" ?>"><?= htmlspecialchars($mensagemStatus[$mensagem] ?? "Ocorreu um erro inesperado") ?></p>
<?php endif; ?>

<div class="pagina-categorias">

    <!-- CABEÇALHO -->
    <header class="categorias-header">

        <div class="categorias-titulo">
            <span class="etiqueta">Gestão de equipamentos</span>

            <h1>Marcas</h1>

            <p>
                Organize os equipamentos por marca e mantenha o catálogo
                fácil de consultar.
            </p>
        </div>

        <div class="categorias-resumo">

            <div class="resumo-item">
                <strong><?= count($marcas) ?></strong>
                <span>Marcas</span>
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
                placeholder="Buscar marca..."
                aria-label="Buscar marca">
        </div>

        <button
            type="button"
            class="botao-nova-categoria"
            id="abrir-modal-categoria">
            <span>+</span>
            Nova marca
        </button>

    </div>


    <!-- LISTA -->
    <section class="categorias-conteudo">

        <div class="categorias-lista">

            <?php foreach ($marcas as $marca): ?>

                <article class="categoria-card <?= $marca["total_equipamentos"] == 0 ? "categoria-sem-equipamentos" : "" ?>">
                    <div class="categoria-card-topo">
                        <span class="categoria-id">
                            <?= htmlspecialchars($marca["id_marca"]) ?>
                        </span>
                        <span class="categoria-quantidade">
                            <strong><?= htmlspecialchars($marca["total_equipamentos"]) ?></strong>
                            <span>Equipamentos</span>
                        </span>
                    </div>

                    <div class="categoria-card-conteudo">
                        <h2><?= htmlspecialchars($marca["nome"]) ?></h2>
                    </div>

                    <div class="categoria-card-rodape">
                        <span class="categoria-status">
                            <span></span>
                            <?= $marca["total_equipamentos"] == 0 ? "Sem equipamentos" : "Possui equipamentos" ?>
                        </span>
                        <div class="categoria-acoes">
                            <form action="<?= BASE_URL ?>/actions/marcas/excluirMarca.php" method="POST">

                                <input
                                    type="hidden"
                                    name="id_marca"
                                    value="<?= htmlspecialchars($marca["id_marca"]) ?>">

                                <button
                                    type="submit"
                                    class="botao-acao perigo"
                                    <?= $marca["total_equipamentos"] != 0 ? 'disabled title="Marca com equipamentos vinculados"' : "" ?>>
                                    Excluir
                                </button>

                            </form>
                        </div>
                    </div>

                </article>

            <?php endforeach; ?>


            <p
                class="categorias-vazio"
                id="categorias-vazio">
                Nenhuma marca encontrada.
            </p>

        </div>


        <p class="categorias-aviso">
            Marcas com equipamentos vinculados não podem ser excluídas.
            Mova os equipamentos para outra marca antes de remover.
        </p>

    </section>

</div>


<!-- MODAL NOVA MARCA -->

<div
    class="modal-overlay"
    id="modal-categoria"
    aria-hidden="true">

    <div class="modal-categoria">

        <div class="modal-cabecalho">

            <div>
                <span class="etiqueta">Marcas</span>

                <h2>Nova marca</h2>

                <p>
                    Cadastre uma marca para organizar seus equipamentos.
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
            action="<?= BASE_URL ?>/actions/marcas/adicionarMarca.php"
            method="POST">

            <label class="campo">
                <span>Nome *</span>

                <input
                    type="text"
                    name="nome"
                    maxlength="60"
                    placeholder="Ex.: Bosch"
                    required>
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
                    Cadastrar marca
                </button>

            </div>

        </form>

    </div>

</div>

<script src="<?= BASE_URL ?>/assets/js/categorias.js"></script>

<?php
require_once __DIR__ . "/../../includes/footer.php";
?>