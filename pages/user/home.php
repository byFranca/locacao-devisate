<?php
require_once __DIR__ . "/../../includes/auth.php";
exigirPerfil([]);

$titulo = "Dashboard";
$cssExtra = [
    "dashboard.css",
];
$mostrarAvisoDemo = $_SESSION['mostrarAvisoDemo'] ?? false;
unset($_SESSION['mostrarAvisoDemo']);
require_once __DIR__ . "/../../includes/header.php";

// primeiro nome para a saudação
$primeiroNome = explode(" ", trim($_SESSION["usuario"]["nome"]))[0];
?>



<div class="demo-modal" id="demoModal"
    <?= !$mostrarAvisoDemo ? 'hidden' : '' ?>>
    <div class="demo-modal-conteudo"
        role="dialog"
        aria-modal="true"
        aria-labelledby="demoTitulo">

        <div class="demo-modal-topo">
            <span class="demo-badge">DEMO SITE</span>
            <i class="fa-solid fa-circle-info"></i>
        </div>

        <h3 id="demoTitulo">Bem-vindo à demonstração!</h3>

        <p>
            A <strong>Devisate Construções</strong> é uma empresa fictícia.
            Esta plataforma foi desenvolvida exclusivamente para fins acadêmicos,
            de estudo e portfólio.
        </p>

        <p>
            Todos os equipamentos, preços e locações apresentados são simulados.
            Nenhuma atividade comercial real é realizada por este site.
        </p>

        <p style="font-size: 0.85em; opacity: 0.8;">
            <em>Demo Site: Fictional company created strictly for educational and portfolio purposes. No real commercial transactions take place here.</em>
        </p>

        <button type="button" id="fecharDemo">
            Entendi, acessar o site
        </button>

    </div>
</div>


<div class="cabecalho-pagina">
    <div>
        <p class="etiqueta">Sua obra, em movimento</p>
        <h1><?= htmlspecialchars($saudacao) ?>, <?= htmlspecialchars($primeiroNome) ?>. Vamos construir?</h1>
        <p class="subtitulo">Acompanhe suas locações, organize as próximas etapas e encontre o equipamento certo.</p>
    </div>

    <a href="<?= BASE_URL ?>/pages/user/catalogo.php" class="botao">+ Solicitar locação</a>
</div>
<div class="bottom">
    <div id="loading" class="loading">
        <div class="spinner"></div>
        <p>Carregando gráficos...</p>
    </div>

    <div class="dashboard" id="dashboard" >
        <div style="max-width: 500px;">
            <canvas id="grafico1"></canvas>
        </div>
        <div style="max-width: 500px;">
            <canvas id="grafico2"></canvas>
        </div>
        <div style="max-width: 500px;">
            <canvas id="grafico3"></canvas>
        </div>
        <div style="max-width: 500px;">
            <canvas id="grafico4"></canvas>
        </div>
        <div style="max-width: 500px;">
            <canvas id="grafico5"></canvas>
        </div>
        <?php if($_SESSION["usuario"]["perfil"]!="CLIENTE"): ?>
        <div style="max-width: 500px;">
            <canvas id="grafico6"></canvas>
        </div>
        <div style="max-width: 500px;">
            <canvas id="grafico7"></canvas>
        </div>
        <?php endif; ?>
    </div>

</div>



<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/graficos.js"></script>


<?php require_once __DIR__ . "/../../includes/footer.php"; ?>