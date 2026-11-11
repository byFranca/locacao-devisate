<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/csrf.php";
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";
require_once __DIR__ . "/../../repositories/LocacoesRepository.php";
require_once __DIR__ . "/../../repositories/ClienteRepository.php";

exigirPerfil([]);

$titulo = "Solicitar Locação";
$cssExtra = ["solicitar_locacao.css"];
$headerAtivo = "catalogo.php";
$dataAtual = date('Y-m-d');

$idEquipamento = $_GET["id"] ?? null;
if (!$idEquipamento) {
    header("Location: " . BASE_URL . "/pages/errors/404.php");
    exit;
}

$equipamentoRepository = new EquipamentoRepository();
$equipamento = $equipamentoRepository->buscarPorId($idEquipamento);
if (!$equipamento) {
    header("Location: " . BASE_URL . "/pages/errors/404.php");
    exit;
}

$imagemEquipamento = $equipamento["imagem"] ? $equipamento["imagem"] : BASE_URL . "/assets/imgs/b.png";

$clienteRepository = new ClienteRepository();
$cliente = $clienteRepository->pegarDadosPorId($_SESSION["usuario"]["id"]);


require_once __DIR__ . "/../../includes/header.php";
?>

<!-- Conteúdo de <main class="conteudo-pagina"> da página "Solicitar locação".
     CSS: assets/css/solicitar_locacao.css (carregar no <head> depois do CSS global) -->

<section class="solicitar-locacao">

    <header class="cabecalho-pagina">
        <span class="etiqueta">Sua obra, em movimento</span>
        <h1>Solicitar locação</h1>
        <p class="subtitulo">Escolha o período e confira os valores antes de enviar sua solicitação.</p>
    </header>

    <form class="solicitar-locacao__form" action="../actions/criar_locacao.php" method="post">
        <!-- <input type="hidden" name="csrf_token" value="..."> -->

        <div class="solicitar-locacao__principal">

            <!-- Equipamento e período -->
            <section class="cartao-locacao">
                <h2 class="cartao-locacao__titulo">Equipamento selecionado</h2>
                <p class="cartao-locacao__descricao">Preencha os dados para reservar sua locação.</p>

                <div class="equipamento-escolhido">
                    <img class="equipamento-escolhido__foto" src="<?= $imagemEquipamento ?>" alt="<?= $equipamento["nome"] ?>">
                    <div class="equipamento-escolhido__info">
                        <h3 class="equipamento-escolhido__nome"><?= $equipamento["nome"] ?></h3>
                        <p class="equipamento-escolhido__detalhe"><?= $equipamento["marca"] ?> • <?= $equipamento["modelo"] ?> • EQ:<?= $equipamento["id_equipamento"] ?></p>
                        <p class="equipamento-escolhido__disponivel"><?= $equipamento["disponivel"] ?> unidades disponíveis para solicitação</p>
                    </div>
                    <a class="botao botao--secundario" href="<?= BASE_URL ?>/pages/user/catalogo.php">Trocar</a>
                </div>

                <div class="grade-campos">
                    <div class="campo">
                        <label for="id_equipamento">Equipamento *</label>
                        <select id="id_equipamento" name="id_equipamento" required>
                            <option value="<?= $equipamento["id_equipamento"] ?>" selected><?= $equipamento["nome"] ?></option>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="quantidade">Quantidade *</label>
                        <input type="number" id="quantidade" name="quantidade" min="1" max="<?= $equipamento["disponivel"] ?>" value="1" required>
                    </div>

                    <div class="campo">
                        <label for="data_inicio">Retirada *</label>
                        <input type="date" min="<?= $dataAtual ?>" id="data_inicio" name="data_inicio" required>
                    </div>

                    <div class="campo">
                        <label for="data_prevista_devolucao">Devolução *</label>
                        <input type="date" id="data_prevista_devolucao" name="data_prevista_devolucao" required>
                    </div>
                </div>
            </section>

            <!-- Local e observação -->
            <section class="cartao-locacao">
                <div class="campo">
                    <label for="local_obra">Local da obra *</label>
                    <input type="text" id="local_obra" name="local_obra" maxlength="255" required
                        placeholder="Rua, número, bairro"
                        value="<?= htmlspecialchars($cliente["endereco"] ?? "") ?>">
                </div>

                <div class="grade-campos grade-campos--local">
                    <div class="campo">
                        <label for="cep_obra">CEP</label>
                        <input type="text" id="cep_obra" name="cep_obra" maxlength="8" inputmode="numeric"
                            placeholder="Somente números"
                            value="<?= htmlspecialchars($cliente["cep"] ?? "") ?>">
                    </div>

                    <div class="campo">
                        <label for="cidade_obra">Cidade *</label>
                        <input type="text" id="cidade_obra" name="cidade_obra" maxlength="80" required
                            value="<?= htmlspecialchars($cliente["cidade"] ?? "") ?>">
                    </div>

                    <div class="campo">
                        <label for="estado_obra">Estado *</label>
                        <input type="text" id="estado_obra" name="estado_obra" maxlength="2" required
                            pattern="[A-Za-z]{2}" placeholder="SP"
                            value="<?= htmlspecialchars($cliente["estado"] ?? "") ?>">
                    </div>
                </div>
            </section>

        </div>

        <!-- Resumo -->
        <aside class="solicitar-locacao__lateral">

            <section class="cartao-locacao resumo">
                <h2 class="cartao-locacao__titulo">Resumo da locação</h2>
                <span class="situacao situacao--pendente">Pendente</span>

                <dl class="resumo__lista">
                    <div class="resumo__linha">
                        <dt>Diária por unidade</dt>
                        <dd id="resumo-diaria">R$ 99,00</dd>
                    </div>
                    <div class="resumo__linha">
                        <dt>Quantidade</dt>
                        <dd id="resumo-quantidade">2 unidades</dd>
                    </div>
                    <div class="resumo__linha">
                        <dt>Período</dt>
                        <dd id="resumo-periodo">7 diárias</dd>
                    </div>
                </dl>

                <div class="resumo__total">
                    <span class="resumo__total-rotulo">Valor total estimado</span>
                    <strong class="resumo__total-valor" id="resumo-total">R$ 1.386,00</strong>
                    <span class="resumo__total-conta" id="resumo-conta">2 × 7 × R$ 99,00</span>
                </div>

                <div class="resumo__acoes">
                    <button type="submit" class="botao">Enviar solicitação</button>
                    <a class="botao botao--secundario" href="catalogo.php">Cancelar</a>
                </div>
            </section>


        </aside>
    </form>

</section>

<?php
require_once __DIR__ . "/../../includes/footer.php";

?>