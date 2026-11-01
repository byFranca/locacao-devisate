<?php
require_once __DIR__ . "/../../includes/auth.php";
exigirPerfil(["ADMIN", "SUPER-ADMIN"]);

$titulo = "Equipamentos";
$cssExtra = [
    "usuarios.css",
];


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
        <p class="cartao-titulo">Modelos cadastrados</p>
        <p class="cartao-numero">06</p>
        <p class="cartao-nota">5 categorias • 5 marcas</p>
    </article>

    <article class="cartao">
        <p class="cartao-titulo">Unidades totais</p>
        <p class="cartao-numero">120</p>
        <p class="cartao-nota">68 disponíveis para locação</p>
    </article>

    <!-- a classe "atraso" deixa o cartão em laranja -->
    <article class="cartao atraso">
        <p class="cartao-titulo">Promoções ativas</p>
        <p class="cartao-numero">01</p>
        <p class="cartao-nota">Betoneira 400 L • 10% de desconto</p>
    </article>

</section>

<!-- ========== Busca e filtros (GET) ========== -->
<form action="<?= BASE_URL ?>/pages/admin/equipamentos.php" method="GET" class="barra-filtros">

    <div class="busca">
        <svg class="icone" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path d="M20 20l-4-4" />
        </svg>
        <input type="search" name="busca" placeholder="Buscar nome, código ou modelo" aria-label="Buscar equipamento">
    </div>

    <select name="categoria" class="seletor" aria-label="Categoria" onchange="this.form.submit()">
        <option value="">Todas as categorias</option>
        <option value="1">Concretagem</option>
        <option value="2">Compactação</option>
        <option value="3">Demolição</option>
    </select>

    <select name="marca" class="seletor" aria-label="Marca" onchange="this.form.submit()">
        <option value="">Todas as marcas</option>
        <option value="Menegotti">Menegotti</option>
        <option value="Bosch">Bosch</option>
        <option value="Husqvarna">Husqvarna</option>
    </select>

    <select name="ativo" class="seletor" aria-label="Situação" onchange="this.form.submit()">
        <option value="1">Ativos</option>
        <option value="0">Inativos</option>
        <option value="">Todos</option>
    </select>

</form>

<!-- ========== Tabela ========== -->
<section class="tabela-card">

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
                    <th scope="col">Ações</th>
                </tr>
            </thead>

            <tbody>

                <!-- ===== LINHA com promoção ===== -->
                <tr>
                    <td data-label="equipamento">
                        <div class="equip-info">
                            <img class="equip-foto" src="<?= BASE_URL ?>/assets/imgs/sem-foto.png" alt="Betoneira 400 L">
                            <div>
                                <strong class="cliente-nome">Betoneira 400 L</strong>
                                <span class="equip-codigo">EQ-001</span>
                            </div>
                        </div>
                    </td>
                    <td data-label="categoria">Concretagem</td>
                    <td data-label="marca">
                        <div>
                            <span class="marca-nome">Menegotti</span>
                            <span class="marca-modelo">Prime 400</span>
                        </div>
                    </td>
                    <td data-label="preço/dia">
                        <div>
                            <span class="preco promo">R$ 99,00</span>
                            <span class="preco-antigo">Promo • de R$ 110,00</span>
                        </div>
                    </td>
                    <td data-label="total">30</td>
                    <td data-label="disponível"><span class="disponivel ok">18</span></td>
                    <td data-label="acoes" class="acoes">
                        <a href="<?= BASE_URL ?>/pages/equipamento_editar.php?id=1">Editar</a>
                        <a href="<?= BASE_URL ?>/pages/equipamento.php?id=1">Detalhes
                            <svg class="icone pequeno" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M7 17L17 7M8 7h9v9" />
                            </svg>
                        </a>
                    </td>
                </tr>

                <!-- ===== LINHA normal ===== -->
                <tr>
                    <td data-label="equipamento">
                        <div class="equip-info">
                            <img class="equip-foto" src="<?= BASE_URL ?>/assets/imgs/sem-foto.png" alt="Compactador de solo">
                            <div>
                                <strong class="cliente-nome">Compactador de solo</strong>
                                <span class="equip-codigo">EQ-002</span>
                            </div>
                        </div>
                    </td>
                    <td data-label="categoria">Compactação</td>
                    <td data-label="marca">
                        <div>
                            <span class="marca-nome">CSM</span>
                            <span class="marca-modelo">CS 70</span>
                        </div>
                    </td>
                    <td data-label="preço/dia"><span class="preco">R$ 145,00</span></td>
                    <td data-label="total">20</td>
                    <td data-label="disponível"><span class="disponivel ok">10</span></td>
                    <td data-label="acoes" class="acoes">
                        <a href="<?= BASE_URL ?>/pages/equipamento_editar.php?id=2">Editar</a>
                        <a href="<?= BASE_URL ?>/pages/equipamento.php?id=2">Detalhes
                            <svg class="icone pequeno" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M7 17L17 7M8 7h9v9" />
                            </svg>
                        </a>
                    </td>
                </tr>

                <!-- ===== LINHA sem estoque (disponível = 0) ===== -->
                <tr>
                    <td data-label="equipamento">
                        <div class="equip-info">
                            <img class="equip-foto" src="<?= BASE_URL ?>/assets/imgs/sem-foto.png" alt="Martelete demolidor">
                            <div>
                                <strong class="cliente-nome">Martelete demolidor</strong>
                                <span class="equip-codigo">EQ-003</span>
                            </div>
                        </div>
                    </td>
                    <td data-label="categoria">Demolição</td>
                    <td data-label="marca">
                        <div>
                            <span class="marca-nome">Bosch</span>
                            <span class="marca-modelo">GSH 11 E</span>
                        </div>
                    </td>
                    <td data-label="preço/dia"><span class="preco">R$ 85,00</span></td>
                    <td data-label="total">25</td>
                    <td data-label="disponível"><span class="disponivel zero">0</span></td>
                    <td data-label="acoes" class="acoes">
                        <a href="<?= BASE_URL ?>/pages/equipamento_editar.php?id=3">Editar</a>
                        <a href="<?= BASE_URL ?>/pages/equipamento.php?id=3">Detalhes
                            <svg class="icone pequeno" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M7 17L17 7M8 7h9v9" />
                            </svg>
                        </a>
                    </td>
                </tr>
                <!-- ===== fim das linhas ===== -->

            </tbody>

        </table>
    </div>

    <div class="tabela-rodape">
        <span>Exibindo 1–3 de 3 equipamentos • preços por unidade</span>
        <div class="paginas">
            <span class="atual">Página 1</span>
        </div>
    </div>

</section>

<?php
require_once __DIR__ . "/../../includes/footer.php";
?>