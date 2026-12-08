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
$disponivel = $equipamento["disponivel"] > 0;
if(!$disponivel){
    header("Location: " . BASE_URL . "/pages/errors/404.php");
    exit;
}

$imagemEquipamento = $equipamento["imagem"] ? $equipamento["imagem"] : BASE_URL . "/assets/imgs/b.png";
$precoDiaria = $equipamento["preco_promocao"] ? $equipamento["preco_promocao"] : $equipamento["preco_dia"];

$clienteRepository = new ClienteRepository();
$cliente = $clienteRepository->pegarDadosPorId($_SESSION["usuario"]["id"]);


$estados = [
    "AC",
    "AL",
    "AP",
    "AM",
    "BA",
    "CE",
    "DF",
    "ES",
    "GO",
    "MA",
    "MT",
    "MS",
    "MG",
    "PA",
    "PB",
    "PR",
    "PE",
    "PI",
    "RJ",
    "RN",
    "RS",
    "RO",
    "RR",
    "SC",
    "SP",
    "SE",
    "TO"
];

require_once __DIR__ . "/../../includes/header.php";
?>


<section class="solicitar-locacao">

    <header class="cabecalho-pagina">
        <span class="etiqueta">Sua obra, em movimento</span>
        <h1>Solicitar locação</h1>
        <p class="subtitulo">Escolha o período e confira os valores antes de enviar sua solicitação.</p>
    </header>

    <form class="solicitar-locacao__form" action="<?= BASE_URL ?>/actions/locacoes/adicionarLocacao_action.php" method="post">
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
                        <label for="cidade_obra">Cidade *</label>
                        <input type="text" id="cidade_obra" name="cidade_obra" maxlength="80" required
                            value="<?= htmlspecialchars($cliente["cidade"] ?? "") ?>">
                    </div>

                    <div class="campo">
                        <label for="estado">Estado *</label>
                        <select id="estado" name="estado" required>
                            <?php foreach ($estados as $uf): ?>
                                <option value="<?= $uf ?>" <?= htmlspecialchars($uf == $cliente["estado"] ? "selected" : "") ?>><?= $uf ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                </div>
                <div class="campo">
                    <label for="observacao">Observação max: 255</label>
                    <textarea id="observacao" name="observacao" rows="4" maxlength="255"
                        placeholder="Algo que a equipe precise saber? (opcional)"></textarea>
                </div>
            </section>

        </div>

        <!-- Resumo -->
        <aside class="solicitar-locacao__lateral">

            <section class="cartao-locacao resumo">
                <h2 class="cartao-locacao__titulo">Resumo da locação</h2>

                <dl class="resumo__lista">
                    <div class="resumo__linha">
                        <dt>Diária por unidade</dt>
                        <dd id="resumo-diaria"> <?= htmlspecialchars($precoDiaria)  ?> </dd>
                    </div>
                    <div class="resumo__linha">
                        <dt>Quantidade</dt>
                        <dd id="resumo-quantidade"></dd>
                    </div>
                    <div class="resumo__linha">
                        <dt>Período</dt>
                        <dd id="resumo-periodo"></dd>
                    </div>
                </dl>

                <div class="resumo__total">
                    <span class="resumo__total-rotulo">Valor total estimado</span>
                    <strong class="resumo__total-valor" id="resumo-total"></strong>
                    <span class="resumo__total-conta" id="resumo-conta"></span>
                </div>

                <div class="resumo__acoes">
                    <button id="botao_enviar" type="submit" disabled class="botao disabled">Enviar solicitação</button>
                    <a class="botao botao--secundario" href="catalogo.php">Cancelar</a>
                </div>
            </section>


        </aside>
    </form>

</section>

<script src="<?= BASE_URL ?>/assets/js/solicitarLocacao.js"></script>
<?php
require_once __DIR__ . "/../../includes/footer.php";

?>