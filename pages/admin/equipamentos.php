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

$mensagensStatus = [
    "sucesso" => ["tipo" => "sucesso", "texto" => "Equipamento atualizado com sucesso."],
    "method" => ["tipo" => "erro", "texto" => "Requisição inválida. Use o formulário para editar."],
    "dados" => ["tipo" => "erro", "texto" => "Dados inválidos. Tente novamente."],
    "quantidade" => ["tipo" => "erro", "texto" => "Quantidade inválida. O total e os disponíveis devem ser números inteiros, e os disponíveis não podem passar do total."],
    "preco" => ["tipo" => "erro", "texto" => "Preço da diária inválido. Informe um valor maior que zero."],
    "erro_banco" => ["tipo" => "erro", "texto" => "Não foi possível salvar as alterações. Tente novamente mais tarde."],
    "excluido" => ["tipo" => "sucesso", "texto" => "Equipamento excluido!"],
    "erroExcluir" => ["tipo" => "erro", "texto" => "Erro ao excluir equipamento"],
    "emUso" => ["tipo" => "erro", "texto" => "Este equipamento possui locações e não pode ser excluído. Inative-o em vez disso."]
];

$codigoStatus = $_GET["status"] ?? "";
$mensagem = is_string($codigoStatus) ? ($mensagensStatus[$codigoStatus] ?? null) : null;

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

<?php if ($mensagem): ?>
    <p class="alerta alerta-<?= htmlspecialchars($mensagem["tipo"]) ?>" role="alert">
        <?= htmlspecialchars($mensagem["texto"]) ?>
    </p>
<?php endif; ?>

<div class="cabecalho-pagina">
    <div>
        <p class="etiqueta">Gestão de equipamentos</p>
        <h1>Equipamentos</h1>
        <p class="subtitulo">Cadastre modelos, preços e especificações. A disponibilidade é integrada à operação.</p>
    </div>

    <div class="cabecalho-acoes">
        <a href="<?= BASE_URL ?>/pages/admin/promocoes.php" class="botao botao-secundario">Gerenciar promoções</a>
        <a href="<?= BASE_URL ?>/pages/admin/marcas.php" class="botao botao-secundario">Gerenciar marcas</a>
        <a href="<?= BASE_URL ?>/pages/admin/categorias.php" class="botao botao-secundario">Gerenciar categorias</a>
        <a href="<?= BASE_URL ?>/pages/admin/gerenciarEquipamento.php" class="botao">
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
                            <td data-label="status"><span class="status <?= $estaAtivo ? "ativo" : "inativo" ?>"><?= $estaAtivo ? "ATIVO" : "INATIVO" ?></span></td>
                            <td data-label="Ações" class="acoes">
                                <div class="acoes-container">

                                    <button type="button"
                                        class="botao-editar-perfil"
                                        data-id="<?= (int) $equipamento["id_equipamento"] ?>"
                                        data-nome="<?= htmlspecialchars($equipamento["nome"], ENT_QUOTES, "UTF-8") ?>"
                                        data-preco-dia="<?= htmlspecialchars($equipamento["preco"] ?? "", ENT_QUOTES, "UTF-8") ?>"
                                        data-preco-promo="<?= htmlspecialchars($equipamento["preco_promocao"] ?? "", ENT_QUOTES, "UTF-8") ?>"
                                        data-categoria="<?= htmlspecialchars($equipamento["id_categoria"] ?? "", ENT_QUOTES, "UTF-8") ?>"
                                        data-total="<?= htmlspecialchars($equipamento["total"] ?? "", ENT_QUOTES, "UTF-8") ?>"
                                        data-disponivel="<?= htmlspecialchars($equipamento["disponivel"] ?? "", ENT_QUOTES, "UTF-8") ?>"
                                        data-ativo="<?= (int) $equipamento["ativo"] ?>">
                                        Editar
                                    </button>

                                    <button type="button"
                                        class="botao-excluir-equipamento"
                                        data-id="<?= (int) $equipamento["id_equipamento"] ?>"
                                        data-nome="<?= htmlspecialchars($equipamento["nome"], ENT_QUOTES, "UTF-8") ?>">
                                        Excluir
                                    </button>

                                    <a href="<?= $linkDetalhes ?>" class="botao-detalhes">
                                        Detalhes
                                        <svg class="icone pequeno" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M7 17L17 7M8 7h9v9" />
                                        </svg>
                                    </a>

                                </div>
                            </td>
                        </tr>

                <?php endforeach;
                endif; ?>



                </tbody>

            </table>
        </div>



</section>

<dialog id="modalEquipamento" class="modal-perfil">
    <form action="<?= BASE_URL ?>/actions/equipamentos/alterarEquipamento.php"
        method="POST">

        <input type="hidden" name="id_equipamento" id="idEquipamento">

        <div class="modal-cabecalho">
            <div>
                <p class="etiqueta">GESTÃO DE EQUIPAMENTOS</p>
                <h2>Editar equipamento</h2>
            </div>

            <button type="button"
                id="fecharModal"
                aria-label="Fechar janela">
                X
            </button>
        </div>

        <p>
            Alterando os dados de
            <strong id="nomeEquipamento"></strong>.
        </p>

        <label for="precoDia">Preço da diária (R$)</label>
        <input type="number" name="preco" id="precoDia"
            step="0.01" min="0" required>


        <label for="total">Total de unidades</label>
        <input type="number" name="total" id="total"
            min="0" required>

        <label for="disponiveis">Unidades disponiveis</label>
        <input type="number" name="disponiveis" id="disponiveis"
            min="0" required>

        <label for="ativo">Status</label>
        <select name="ativo" id="ativo" required>
            <option value="1">ATIVO</option>
            <option value="0">INATIVO</option>
        </select>

        <label for="categoria">Categoria</label>
        <select name="categoria" id="categoria">
            <?php if ($categorias):
                foreach ($categorias as $categoria): ?>
                    <option value="<?= htmlspecialchars($categoria["id_categoria"]) ?>"><?= $categoria["nome"] ?></option>
            <?php endforeach;
            endif; ?>
        </select>

        <p class="modal-aviso" id="avisoPreco" hidden>
            Atenção: o preço promocional deve ser menor que o preço da diária.
        </p>

        <div class="modal-acoes">
            <button type="button" id="cancelarModal">
                Cancelar
            </button>

            <button type="submit">
                Salvar alterações
            </button>
        </div>
    </form>
</dialog>

<dialog id="modalExcluirEquipamento" class="modal-perfil">

    <form method="POST"
        action="<?= BASE_URL ?>/actions/equipamentos/excluirEquipamento.php">

        <input type="hidden"
            name="id_equipamento"
            id="idExcluirEquipamento">

        <div class="modal-cabecalho">
            <div>
                <p class="etiqueta">GESTÃO DE EQUIPAMENTOS</p>
                <h2>Excluir equipamento</h2>
            </div>

            <button type="button"
                id="fecharModalExcluir"
                aria-label="Fechar janela">
                X
            </button>
        </div>

        <p>
            Tem certeza de que deseja excluir
            <strong id="nomeExcluirEquipamento"></strong>?

            Essa ação não poderá ser desfeita.
        </p>

        <div class="modal-acoes">

            <button type="button" id="cancelarExcluir">
                Cancelar
            </button>

            <button type="submit" class="botao-excluir-confirmar">
                Excluir equipamento
            </button>

        </div>

    </form>

</dialog>

<script src="<?= BASE_URL ?>/assets/js/janelaEquipamento.js"></script>

<?php
require_once __DIR__ . "/../../includes/footer.php";
?>