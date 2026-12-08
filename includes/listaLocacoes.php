<?php
// Usado pelas duas páginas. Precisa de: $locacoes e $ehAdmin

$estados = [
    "PENDENTE" => ["agendada", "Pendente"],
    "ATIVA" => ["andamento", "Ativa"],
    "DEVOLVIDA" => ["ativa", "Devolvida"],
    "CANCELADA" => ["inativa", "Cancelada"],
];

$contagem = array_fill_keys(array_keys($estados), 0);

foreach ($locacoes as $l) {
    $contagem[$l["status"]]++;
}

$filtros = [
    "todas" => "Todas",
    "PENDENTE" => "Pendentes",
    "ATIVA" => "Ativas",
    "DEVOLVIDA" => "Devolvidas",
    "CANCELADA" => "Canceladas",
];

$acaoUrl = BASE_URL . "/actions/locacoes/" . ($ehAdmin ? "alterarStatus.php" : "cancelarMinhaLocacao.php");
?>

<div class="categorias-controle">
    <div class="busca-wrapper">
        <svg class="icone-busca" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="11" cy="11" r="6"></circle>
            <path d="m16 16 4 4"></path>
        </svg>
        <input type="search" id="busca-locacao" class="categorias-busca"
            placeholder="<?= $ehAdmin ? "Buscar por produto ou cliente..." : "Buscar por produto..." ?>"
            aria-label="Buscar locação">
    </div>
</div>

<div class="promocoes-filtros" role="group" aria-label="Filtrar locações por status">
    <?php foreach ($filtros as $valor => $rotulo): ?>
        <button type="button" class="filtro-promocao <?= $valor === "todas" ? "ativo" : "" ?>"
            data-filtro="<?= $valor ?>">
            <?= $rotulo ?>
            <span><?= $valor === "todas" ? count($locacoes) : $contagem[$valor] ?></span>
        </button>
    <?php endforeach; ?>
</div>

<section class="categorias-conteudo">
    <div class="categorias-lista">

        <?php foreach ($locacoes as $l):
            [$classe, $texto] = $estados[$l["status"]];

            if ($l["status"] === "ATIVA" && $l["data_prevista_devolucao"] < date("Y-m-d")) {
                $texto = "Atrasada";
            }

            $busca = $l["equipamento"] . ($ehAdmin ? " " . $l["cliente"] : "");
        ?>
            <article class="promocao-card manutencao-card locacao-card" data-estado="<?= $l["status"] ?>"
                data-busca="<?= htmlspecialchars(mb_strtolower($busca)) ?>">

                <div class="promocao-card-topo">
                    <span class="categoria-id">Locação <?= (int) $l["id_locacao"] ?></span>
                    <span class="promocao-selo promocao-selo-<?= $classe ?>">
                        <span></span>
                        <?= $texto ?>
                    </span>
                </div>

                <div class="promocao-card-conteudo">
                    <h2><?= htmlspecialchars($l["equipamento"]) ?></h2>
                    <p class="manutencao-tipo">
                        <?= (int) $l["quantidade"] ?> un. · R$ <?= number_format($l["valor_total"], 2, ",", ".") ?>
                    </p>
                    <?php if ($ehAdmin): ?>
                        <p class="manutencao-descricao">Cliente: <?= htmlspecialchars($l["cliente"]) ?></p>
                    <?php endif; ?>
                    <p class="manutencao-descricao">Obra: <?= htmlspecialchars($l["local_obra"]) ?></p>
                    <?php if ($l["observacao"]): ?>
                        <p class="manutencao-descricao">Obs.: <?= htmlspecialchars($l["observacao"]) ?></p>
                    <?php endif; ?>
                </div>

                <div class="promocao-validade">
                    <div>
                        <small>Início</small>
                        <span><?= date("d/m/Y", strtotime($l["data_inicio"])) ?></span>
                    </div>
                    <div>
                        <small>Previsão</small>
                        <span><?= date("d/m/Y", strtotime($l["data_prevista_devolucao"])) ?></span>
                    </div>
                    <div>
                        <small>Devolvida em</small>
                        <span><?= $l["data_devolucao"] ? date("d/m/Y", strtotime($l["data_devolucao"])) : "-" ?></span>
                    </div>
                </div>

                <?php
                $botoes = [];

                if ($l["status"] === "PENDENTE") {
                    if ($ehAdmin) {
                        $botoes["aprovar"] = "Aprovar";
                    }
                    $botoes["cancelar"] = "Cancelar";
                } elseif ($l["status"] === "ATIVA" && $ehAdmin) {
                    $botoes["devolver"] = "Marcar como devolvida";
                }
                ?>

                <?php if ($botoes): ?>
                    <div class="categoria-card-rodape">
                        <div class="categoria-acoes">
                            <?php foreach ($botoes as $acao => $rotulo): ?>
                                <form method="POST" action="<?= $acaoUrl ?>">
                                    <input type="hidden" name="id_locacao" value="<?= (int) $l["id_locacao"] ?>">
                                    <input type="hidden" name="acao" value="<?= $acao ?>">
                                    <button type="submit"
                                        class="botao-acao <?= $acao === "cancelar" ? "perigo" : "" ?>"><?= $rotulo ?></button>
                                </form>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

            </article>
        <?php endforeach; ?>

        <p class="categorias-vazio" id="locacoes-vazio">Nenhuma locação encontrada.</p>

    </div>
</section>

<script src="<?= BASE_URL ?>/assets/js/locacoes.js"></script>
