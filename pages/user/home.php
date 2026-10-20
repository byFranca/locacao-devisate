<?php
require_once __DIR__ . "/../../includes/auth.php";
exigirPerfil([]);

$titulo = "Dashboard";

require_once __DIR__ . "/../../includes/header.php";

// primeiro nome para a saudação
$primeiroNome = explode(" ", trim($_SESSION["usuario"]["nome"]))[0];
?>

<div class="cabecalho-pagina">
    <div>
        <p class="etiqueta">Sua obra, em movimento</p>
        <h1><?= htmlspecialchars($saudacao) ?>, <?= htmlspecialchars($primeiroNome) ?>. Vamos construir?</h1>
        <p class="subtitulo">Acompanhe suas locações, organize as próximas etapas e encontre o equipamento certo.</p>
    </div>

    <a href="<?= BASE_URL ?>/pages/user/catalogo.php" class="botao">+ Solicitar locação</a>
</div>

<?php require_once __DIR__ . "/../../includes/footer.php"; ?>