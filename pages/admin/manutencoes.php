<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../repositories/ManutencaoRepository.php";
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";

exigirPerfil(["ADMIN", "SUPER-ADMIN", "GERENTE"]);

$titulo = "Manutenções";
$cssExtra = [
    "categoria.css",
    "promocoes.css",
    "manutencoes.css"
];

$mensagemStatus = [
    "sucessoAdicionar" => "Manutenção registrada com sucesso!",
    "sucessoIniciar" => "Manutenção iniciada. O equipamento foi inativado.",
    "sucessoConcluir" => "Manutenção concluída. O equipamento foi reativado.",
    "sucessoCancelar" => "Manutenção cancelada com sucesso!",
    "method" => "Erro no metodo de envio",
    "campos" => "Preencha os campos obrigatórios corretamente!",
    "custo" => "O custo deve ser maior ou igual a zero!",
    "vazio" => "Passe um ID valido para a manutenção",
    "ocupado" => "Não foi possível iniciar: o equipamento já está em manutenção ou o registro não está agendado.",
    "invalida" => "Essa ação não é permitida para o status atual.",
    "banco" => "Nao foi possivel realizar a ação. Tente novamente em alguns instantes"
];

$mensagem = $_GET["status"] ?? "";

$headerAtivo = "manutencoes";

$equipamentoRepository = new EquipamentoRepository();
$manutencaoRepository = new ManutencaoRepository();
$manutencoes = $manutencaoRepository->listar();
$equipamentos = $equipamentoRepository->buscarTodos();

function dinheiro(float $valor): string
{
    return "R$ " . number_format($valor, 2, ",", ".");
}

function dataBr(?string $data): string
{
    return $data ? date("d/m/Y", strtotime($data)) : "-";
}

$estados = [
    "EM_ANDAMENTO" => ["andamento", "Em andamento"],
    "AGENDADA" => ["agendada", "Agendada"],
    "CONCLUIDA" => ["ativa", "Concluída"],
    "CANCELADA" => ["inativa", "Cancelada"],
];

$contagem = array_fill_keys(array_keys($estados), 0);

foreach ($manutencoes as $m) {
    $contagem[$m["status"]]++;
}

$total = count($manutencoes);

require_once __DIR__ . "/../../includes/header.php";
?>

<?php if ($mensagem !== ""): ?>
    <p class="mensagem <?= str_contains($mensagem, "sucesso") ? "acerto" : "erro" ?>">
        <?= htmlspecialchars($mensagemStatus[$mensagem] ?? "Ocorreu um erro inesperado") ?>
    </p>
<?php endif; ?>

<div class="pagina-categorias pagina-manutencoes">

    <header class="categorias-header">
        <div class="categorias-titulo">
            <span class="etiqueta">Gestão de equipamentos</span>
            <h1>Manutenções</h1>
            <p>Acompanhe os equipamentos em manutenção, agende novas e conclua as que estão em andamento.</p>
        </div>

        <div class="categorias-resumo">
            <div class="resumo-item">
                <strong><?= $contagem["EM_ANDAMENTO"] ?></strong>
                <span>Em andamento</span>
            </div>
            <div class="resumo-item">
                <strong><?= $contagem["AGENDADA"] ?></strong>
                <span>Agendadas</span>
            </div>
            <div class="resumo-item">
                <strong><?= $total ?></strong>
                <span>Total</span>
            </div>
        </div>
    </header>

    <div class="categorias-controle">
        <div class="busca-wrapper">
            <svg class="icone-busca" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="6"></circle>
                <path d="m16 16 4 4"></path>
            </svg>
            <input type="search" id="busca-manutencao" class="categorias-busca" placeholder="Buscar por produto..."
                aria-label="Buscar manutenção por produto">
        </div>

        <button type="button" class="botao-nova-categoria" id="abrir-modal-manutencao">
            <span>+</span>
            Nova manutenção
        </button>
    </div>

    <div class="promocoes-filtros" role="group" aria-label="Filtrar manutenções por status">
        <?php
        $filtros = [
            "EM_ANDAMENTO" => "Em andamento",
            "AGENDADA" => "Agendadas",
            "CONCLUIDA" => "Concluídas",
            "CANCELADA" => "Canceladas",
            "todas" => "Todas",
        ];

        foreach ($filtros as $valor => $rotulo):
            $quantidade = $valor === "todas" ? $total : $contagem[$valor];
        ?>
            <button type="button" class="filtro-promocao <?= $valor === "EM_ANDAMENTO" ? "ativo" : "" ?>"
                data-filtro="<?= $valor ?>" aria-pressed="<?= $valor === "EM_ANDAMENTO" ? "true" : "false" ?>">
                <?= $rotulo ?>
                <span><?= $quantidade ?></span>
            </button>
        <?php endforeach; ?>
    </div>

    <section class="categorias-conteudo">
        <div class="categorias-lista">

            <?php foreach ($manutencoes as $m):
                [$classe, $textoEstado] = $estados[$m["status"]];
            ?>
                <article class="promocao-card manutencao-card" data-estado="<?= $m["status"] ?>"
                    data-produto="<?= htmlspecialchars(mb_strtolower($m["nome"])) ?>"
                    <?= $m["status"] !== "EM_ANDAMENTO" ? "hidden" : "" ?>>

                    <div class="promocao-card-topo">
                        <span class="categoria-id">Produto <?= (int) $m["id_equipamento"] ?></span>
                        <span class="promocao-selo promocao-selo-<?= $classe ?>">
                            <span></span>
                            <?= $textoEstado ?>
                        </span>
                    </div>

                    <div class="promocao-card-conteudo">
                        <h2><?= htmlspecialchars($m["nome"]) ?></h2>
                        <p class="manutencao-tipo">
                            <?= $m["tipo"] === "CORRETIVA" ? "Corretiva" : "Preventiva" ?>
                            · <?= (int) $m["quantidade"] ?> un.
                        </p>
                        <p class="manutencao-descricao">
                            <?= htmlspecialchars($m["descricao"] ?: "Sem descrição.") ?>
                        </p>
                    </div>

                    <div class="promocao-validade">
                        <div>
                            <small>Agendada para</small>
                            <span><?= dataBr($m["data_agendada"]) ?></span>
                        </div>
                        <div>
                            <small>Concluída em</small>
                            <span><?= dataBr($m["data_conclusao"]) ?></span>
                        </div>
                        <div>
                            <small>Custo</small>
                            <span><?= $m["status"] === "CONCLUIDA" ? dinheiro($m["custo"]) : "-" ?></span>
                        </div>
                    </div>

                    <?php if (in_array($m["status"], ["AGENDADA", "EM_ANDAMENTO"], true)): ?>
                        <div class="categoria-card-rodape">
                            <div class="categoria-acoes">

                                <?php if ($m["status"] === "AGENDADA"): ?>
                                    <form method="POST" action="<?= BASE_URL ?>/actions/manutencoes/iniciarManutencao.php">
                                        <input type="hidden" name="id_manutencao" value="<?= (int) $m["id_manutencao"] ?>">
                                        <button type="submit" class="botao-acao">Iniciar</button>
                                    </form>
                                <?php else: ?>
                                    <button type="button" class="botao-acao botao-concluir"
                                        data-id="<?= (int) $m["id_manutencao"] ?>"
                                        data-nome="<?= htmlspecialchars($m["nome"]) ?>">
                                        Concluir
                                    </button>
                                <?php endif; ?>

                                <button type="button" class="botao-acao perigo botao-cancelar"
                                    data-id="<?= (int) $m["id_manutencao"] ?>"
                                    data-nome="<?= htmlspecialchars($m["nome"]) ?>">
                                    Cancelar
                                </button>

                            </div>
                        </div>
                    <?php endif; ?>

                </article>
            <?php endforeach; ?>

            <p class="categorias-vazio" id="manutencoes-vazio">Nenhuma manutenção encontrada.</p>

        </div>

        <p class="categorias-aviso">
            O equipamento fica inativo enquanto a manutenção estiver em andamento.
        </p>
    </section>

</div>


<!-- MODAL NOVA MANUTENÇÃO -->
<div class="modal-overlay" id="modal-manutencao" aria-hidden="true">
    <div class="modal-categoria">

        <div class="modal-cabecalho">
            <div>
                <span class="etiqueta">Manutenções</span>
                <h2>Nova manutenção</h2>
                <p>Escolha o equipamento e descreva o serviço.</p>
            </div>
            <button type="button" class="modal-fechar" data-fechar aria-label="Fechar">×</button>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/actions/manutencoes/adicionarManutencao.php">

            <label class="campo">
                <span>Equipamento *</span>
                <select name="id_equipamento" required>
                    <option value="">Selecione um equipamento</option>
                    <?php foreach ($equipamentos as $equipamento): ?>
                        <option value="<?= (int) $equipamento["id_equipamento"] ?>">
                            <?= htmlspecialchars($equipamento["nome"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <div class="campo-linha">
                <label class="campo">
                    <span>Tipo *</span>
                    <select name="tipo" required>
                        <option value="PREVENTIVA">Preventiva</option>
                        <option value="CORRETIVA">Corretiva</option>
                    </select>
                </label>

                <label class="campo">
                    <span>Quantidade *</span>
                    <input type="number" name="quantidade" min="1" step="1" value="1" required>
                </label>
            </div>

            <label class="campo">
                <span>Data agendada *</span>
                <input type="date" name="data_agendada" value="<?= date("Y-m-d") ?>" required>
            </label>

            <label class="campo">
                <span>Descrição</span>
                <textarea name="descricao" maxlength="255" rows="3"></textarea>
            </label>

            <label class="campo-check">
                <input type="checkbox" name="iniciar_agora" value="1">
                <span>Iniciar agora (inativa o equipamento)</span>
            </label>

            <div class="modal-botoes">
                <button type="button" class="botao-secundario" data-fechar>Voltar</button>
                <button type="submit" class="botao">Registrar</button>
            </div>

        </form>
    </div>
</div>


<!-- MODAL CONCLUIR -->
<div class="modal-overlay" id="modal-concluir" aria-hidden="true">
    <div class="modal-categoria modal-confirmacao">

        <div class="modal-cabecalho">
            <div>
                <span class="etiqueta">Manutenções</span>
                <h2>Concluir manutenção</h2>
                <p>Informe o custo para concluir a manutenção de <strong class="modal-nome"></strong>.</p>
            </div>
            <button type="button" class="modal-fechar" data-fechar aria-label="Fechar">×</button>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/actions/manutencoes/concluirManutencao.php">
            <input type="hidden" name="id_manutencao" class="modal-id">

            <label class="campo">
                <span>Custo (R$) *</span>
                <input type="number" name="custo" min="0" step="0.01" value="0" required>
            </label>

            <div class="modal-botoes">
                <button type="button" class="botao-secundario" data-fechar>Voltar</button>
                <button type="submit" class="botao">Concluir</button>
            </div>
        </form>
    </div>
</div>


<!-- MODAL CANCELAR -->
<div class="modal-overlay" id="modal-cancelar" aria-hidden="true">
    <div class="modal-categoria modal-confirmacao">

        <div class="modal-cabecalho">
            <div>
                <span class="etiqueta">Manutenções</span>
                <h2>Cancelar manutenção</h2>
                <p>Tem certeza que deseja cancelar a manutenção de <strong class="modal-nome"></strong>?</p>
            </div>
            <button type="button" class="modal-fechar" data-fechar aria-label="Fechar">×</button>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/actions/manutencoes/cancelarManutencao.php">
            <input type="hidden" name="id_manutencao" class="modal-id">

            <div class="modal-botoes">
                <button type="button" class="botao-secundario" data-fechar>Voltar</button>
                <button type="submit" class="botao botao-perigo">Cancelar manutenção</button>
            </div>
        </form>
    </div>
</div>

<script src="<?= BASE_URL ?>/assets/js/manutencoes.js"></script>

<?php
require_once __DIR__ . "/../../includes/footer.php";
?>
