<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../repositories/PromocaoRepository.php";
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";

exigirPerfil(["ADMIN", "SUPER-ADMIN", "GERENTE"]);

$titulo = "Promoções";
$cssExtra = [
    "categoria.css",
    "promocoes.css"
];

$mensagemStatus = [
    "sucessoAdicionar" => "Promoção criada com sucesso!",
    "sucessoEditar" => "Promoção editada com sucesso!",
    "sucessoApagar" => "Promoção apagada com sucesso!",
    "method" => "Erro no metodo de envio",
    "campos" => "Preencha todos os campos antes de salvar a promoção!",
    "datas" => "A data final não pode ser anterior à data de início!",
    "preco" => "O preço promocional deve ser maior ou igual a zero!",
    "vazio" => "Passe um ID valido para a promoção",
    "banco" => "Nao foi possivel realizar a ação. Tente novamente em alguns instantes"
];

$mensagem = $_GET["status"] ?? "";

$headerAtivo = "equipamentos.php";

$equipamentoRepository = new EquipamentoRepository();
$promocaoRepository = new PromocaoRepository();
$promocoes = $promocaoRepository->pegarPromocoes();
$equipamentos = $equipamentoRepository->buscarTodos();

/* ---------- Helpers de exibição ---------- */

$hoje = new DateTime("today");

function dinheiro(float $valor): string
{
    return "R$ " . number_format($valor, 2, ",", ".");
}

function dataBr(string $data): string
{
    return date("d/m/Y", strtotime($data));
}

/**
 * Define o estado da promoção a partir de ativo + datas.
 * Retorna [classe CSS, texto do selo].
 */
function estadoPromocao(array $p, DateTime $hoje): array
{
    $inicio = new DateTime($p["data_inicio"]);
    $fim = new DateTime($p["data_fim"]);

    if (!$p["ativo"]) {
        return ["inativa", "Desativada"];
    }
    if ($hoje < $inicio) {
        return ["agendada", "Agendada"];
    }
    if ($hoje > $fim) {
        return ["expirada", "Expirada"];
    }
    return ["ativa", "Em vigor"];
}

function textoPrazo(array $p, DateTime $hoje): string
{
    $inicio = new DateTime($p["data_inicio"]);
    $fim = new DateTime($p["data_fim"]);

    if ($hoje < $inicio) {
        $dias = (int) $hoje->diff($inicio)->days;
        return $dias === 1 ? "Começa amanhã" : "Começa em $dias dias";
    }
    if ($hoje > $fim) {
        return "Encerrada";
    }
    $dias = (int) $hoje->diff($fim)->days;
    if ($dias === 0) {
        return "Termina hoje";
    }
    return $dias === 1 ? "Resta 1 dia" : "Restam $dias dias";
}

$contagem = ["ativa" => 0, "agendada" => 0, "expirada" => 0, "inativa" => 0];

foreach ($promocoes as $p) {
    [$estado] = estadoPromocao($p, $hoje);
    $contagem[$estado]++;
}

$totalPromocoes = count($promocoes);

require_once __DIR__ . "/../../includes/header.php";
?>

<?php if ($mensagem !== ""): ?>
    <p class="mensagem <?= htmlspecialchars(str_contains($mensagem, "sucesso") ? "acerto" : "erro") ?>">
        <?= htmlspecialchars($mensagemStatus[$mensagem] ?? "Ocorreu um erro inesperado") ?>
    </p>
<?php endif; ?>

<div class="pagina-categorias pagina-promocoes">

    <!-- CABEÇALHO -->
    <header class="categorias-header">

        <div class="categorias-titulo">
            <span class="etiqueta">Gestão de equipamentos</span>

            <h1>Promoções</h1>

            <p>
                Defina preços promocionais por período e acompanhe o que
                está em vigor, agendado ou já encerrado.
            </p>
        </div>

        <div class="categorias-resumo">

            <div class="resumo-item">
                <strong><?= $contagem["ativa"] ?></strong>
                <span>Em vigor</span>
            </div>

            <div class="resumo-item">
                <strong><?= $contagem["agendada"] ?></strong>
                <span>Agendadas</span>
            </div>

            <div class="resumo-item">
                <strong><?= $totalPromocoes ?></strong>
                <span>Total</span>
            </div>

        </div>

    </header>


    <!-- BARRA DE CONTROLE -->
    <div class="categorias-controle">

        <div class="busca-wrapper">
            <svg class="icone-busca" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="6"></circle>
                <path d="m16 16 4 4"></path>
            </svg>

            <input type="search" id="busca-promocao" class="categorias-busca" placeholder="Buscar por produto..."
                aria-label="Buscar promoção por produto">
        </div>

        <button type="button" class="botao-nova-categoria" id="abrir-modal-promocao">
            <span>+</span>
            Nova promoção
        </button>

    </div>


    <!-- FILTRO POR SITUAÇÃO -->
    <div class="promocoes-filtros" role="group" aria-label="Filtrar promoções por situação">
        <?php
        $filtros = [
            "ativa" => "Em vigor",
            "agendada" => "Agendadas",
            "expirada" => "Encerradas",
            "inativa" => "Desativadas",
            "todas" => "Todas",
        ];

        foreach ($filtros as $valor => $rotulo):
            $quantidade = $valor === "todas" ? $totalPromocoes : $contagem[$valor];
        ?>
            <button type="button" class="filtro-promocao <?= $valor === "ativa" ? "ativo" : "" ?>"
                data-filtro="<?= $valor ?>" aria-pressed="<?= $valor === "ativa" ? "true" : "false" ?>">
                <?= $rotulo ?>
                <span><?= $quantidade ?></span>
            </button>
        <?php endforeach; ?>
    </div>


    <!-- LISTA -->
    <section class="categorias-conteudo">

        <div class="categorias-lista" id="lista-promocoes">

            <?php foreach ($promocoes as $promocao):
                [$estado, $textoEstado] = estadoPromocao($promocao, $hoje);
                $desconto = $promocao["preco_dia"] > 0
                    ? (int) round((1 - $promocao["preco_promocional"] / $promocao["preco_dia"]) * 100)
                    : 0;
            ?>

                <article class="promocao-card promocao-<?= $estado ?>" data-estado="<?= $estado ?>"
                    data-produto="<?= htmlspecialchars(mb_strtolower($promocao["nome"])) ?>"
                    <?= $estado !== "ativa" ? "hidden" : "" ?>>

                    <div class="promocao-card-topo">
                        <span class="categoria-id">
                            Produto <?= htmlspecialchars($promocao["id_equipamento"]) ?>
                        </span>

                        <span class="promocao-selo promocao-selo-<?= $estado ?>">
                            <span></span>
                            <?= $textoEstado ?>
                        </span>
                    </div>

                    <div class="promocao-card-conteudo">

                        <h2><?= htmlspecialchars($promocao["nome"]) ?></h2>

                        <div class="promocao-precos">
                            <div class="promocao-preco">
                                <small>De</small>
                                <s><?= dinheiro($promocao["preco_dia"]) ?></s>
                            </div>

                            <div class="promocao-preco promocao-preco-novo">
                                <small>Por</small>
                                <strong><?= dinheiro($promocao["preco_promocional"]) ?></strong>
                            </div>

                            <?php if ($desconto > 0): ?>
                                <span class="promocao-desconto">-<?= $desconto ?>%</span>
                            <?php endif; ?>
                        </div>

                        <span class="promocao-diaria">valores por dia de locação</span>

                    </div>

                    <div class="promocao-validade">
                        <div>
                            <small>Início</small>
                            <span><?= dataBr($promocao["data_inicio"]) ?></span>
                        </div>
                        <div>
                            <small>Expira em</small>
                            <span><?= dataBr($promocao["data_fim"]) ?></span>
                        </div>
                        <div>
                            <small>Situação</small>
                            <span><?= textoPrazo($promocao, $hoje) ?></span>
                        </div>
                    </div>

                    <div class="categoria-card-rodape">
                        <div class="categoria-acoes">

                            <button type="button" class="botao-acao botao-editar-promocao"
                                data-id="<?= (int) $promocao["id_promocao"] ?>"
                                data-equipamento="<?= (int) $promocao["id_equipamento"] ?>"
                                data-preco="<?= htmlspecialchars($promocao["preco_promocional"]) ?>"
                                data-inicio="<?= htmlspecialchars($promocao["data_inicio"]) ?>"
                                data-fim="<?= htmlspecialchars($promocao["data_fim"]) ?>"
                                data-ativo="<?= (int) $promocao["ativo"] ?>">
                                Editar
                            </button>

                            <button type="button" class="botao-acao perigo botao-excluir-promocao"
                                data-id="<?= (int) $promocao["id_promocao"] ?>"
                                data-nome="<?= htmlspecialchars($promocao["nome"]) ?>">
                                Excluir
                            </button>

                        </div>
                    </div>

                </article>

            <?php endforeach; ?>

            <p class="categorias-vazio" id="promocoes-vazio" <?= empty($promocoes) ? 'style="display:block"' : "" ?>>
                Nenhuma promoção encontrada.
            </p>

        </div>

        <p class="categorias-aviso">
            O preço promocional só vale entre a data de início e a data final,
            e apenas enquanto a promoção estiver ativada.
        </p>

    </section>

</div>


<!-- MODAL ADICIONAR / EDITAR PROMOÇÃO -->

<div class="modal-overlay" id="modal-promocao" aria-hidden="true">

    <div class="modal-categoria">

        <div class="modal-cabecalho">

            <div>
                <span class="etiqueta">Promoções</span>

                <h2 id="modal-promocao-titulo">Nova promoção</h2>

                <p>
                    Escolha o equipamento e defina o preço e o período.
                </p>
            </div>

            <button type="button" class="modal-fechar" id="fechar-modal-promocao" aria-label="Fechar">
                ×
            </button>

        </div>


        <form id="form-promocao" method="POST" action="<?= BASE_URL ?>/actions/promocoes/adicionarPromocao.php"
            data-action-adicionar="<?= BASE_URL ?>/actions/promocoes/adicionarPromocao.php"
            data-action-editar="<?= BASE_URL ?>/actions/promocoes/editarPromocao.php">

            <input type="hidden" name="id_promocao" id="campo-id-promocao" value="">

            <label class="campo">
                <span>Equipamento *</span>

                <select name="id_equipamento" id="campo-equipamento" required>
                    <option value="">Selecione um equipamento</option>
                    <?php foreach ($equipamentos as $equipamento): ?>
                        <option value="<?= (int) $equipamento["id_equipamento"] ?>"
                            data-preco="<?= htmlspecialchars($equipamento["preco_dia"]) ?>">
                            <?= htmlspecialchars($equipamento["nome"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <p class="campo-dica" id="dica-preco-normal">
                    Selecione um equipamento para ver o preço normal.
                </p>
            </label>


            <label class="campo">
                <span>Preço promocional (por dia) *</span>

                <input type="number" name="preco_promocional" id="campo-preco" min="0" step="0.01"
                    placeholder="Ex.: 95,00" required>
            </label>


            <div class="campo-linha">

                <label class="campo">
                    <span>Data de início *</span>

                    <input type="date" name="data_inicio" id="campo-inicio" required>
                </label>

                <label class="campo">
                    <span>Data final *</span>

                    <input type="date" name="data_fim" id="campo-fim" required>
                </label>

            </div>


            <label class="campo-check">
                <input type="checkbox" name="ativo" id="campo-ativo" value="1" checked>
                <span>Promoção ativada</span>
            </label>


            <div class="modal-botoes">

                <button type="button" class="botao-secundario" id="cancelar-modal-promocao">
                    Cancelar
                </button>

                <button type="submit" class="botao" id="botao-salvar-promocao">
                    Cadastrar promoção
                </button>

            </div>

        </form>

    </div>

</div>


<!-- MODAL CONFIRMAR EXCLUSÃO -->

<div class="modal-overlay" id="modal-excluir-promocao" aria-hidden="true">

    <div class="modal-categoria modal-confirmacao">

        <div class="modal-cabecalho">

            <div>
                <span class="etiqueta">Promoções</span>

                <h2>Excluir promoção</h2>

                <p>
                    Tem certeza que deseja excluir a promoção de
                    <strong id="excluir-promocao-nome"></strong>?
                    Essa ação não pode ser desfeita.
                </p>
            </div>

            <button type="button" class="modal-fechar" id="fechar-modal-excluir" aria-label="Fechar">
                ×
            </button>

        </div>

        <form method="POST" action="<?= BASE_URL ?>/actions/promocoes/excluirPromocao.php">

            <input type="hidden" name="id_promocao" id="excluir-promocao-id" value="">

            <div class="modal-botoes">

                <button type="button" class="botao-secundario" id="cancelar-modal-excluir">
                    Cancelar
                </button>

                <button type="submit" class="botao botao-perigo">
                    Excluir promoção
                </button>

            </div>

        </form>

    </div>

</div>

<script src="<?= BASE_URL ?>/assets/js/promocoes.js"></script>

<?php
require_once __DIR__ . "/../../includes/footer.php";
?>