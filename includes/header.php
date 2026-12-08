<?php
require_once __DIR__ . "/../config/app.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuario = $_SESSION["usuario"] ?? ["nome" => "Visitante", "perfil" => "CLIENTE"];

$titulo = $titulo ?? "Devisate Construções";

$cssExtra = $cssExtra ?? null;


$menus = [
    "CLIENTE" => [
        ["Dashboard", "user/home.php"],
        ["Catálogo", "user/catalogo.php"],
        ["Minhas locações", "user/minhas_locacoes.php"],
        ["Histórico", "user/historico.php"],
        ["Perfil", "user/perfil.php"],
    ],
    "GERENTE" => [
        ["Dashboard", "user/home.php"],
        ["Catálogo", "user/catalogo.php"],
        ["Locações", "admin/locacoes.php"],
        ["Manutenções", "admin/manutencoes.php"],
        ["Perfil", "user/perfil.php"],
    ],
    "ADMIN" => [
        ["Dashboard", "user/home.php"],
        ["Catálogo", "user/catalogo.php"],
        ["Locações", "admin/locacoes.php"],
        ["Manutenções", "admin/manutencoes.php"],
        ["Equipamentos", "admin/equipamentos.php"],
        ["Usuários", "admin/usuarios.php"],
        ["Perfil", "user/perfil.php"],
    ],

    "SUPER-ADMIN" => [
        ["Dashboard", "user/home.php"],
        ["Catálogo", "user/catalogo.php"],
        ["Locações", "admin/locacoes.php"],
        ["Manutenções", "admin/manutencoes.php"],
        ["Equipamentos", "admin/equipamentos.php"],
        ["Usuários", "admin/usuarios.php"],
        ["Perfil", "user/perfil.php"],
    ],
];

$perfil = $usuario["perfil"];
$itens = $menus[$perfil] ?? $menus["CLIENTE"];

date_default_timezone_set("America/Sao_Paulo");

$hora = date("H");
$saudacao = ($hora >= 00 && $hora < 6) ? "Boa madrugada" : (($hora >= 6 && $hora < 13) ? "Bom dia" : (($hora >= 13 && $hora < 18) ? "Boa Tarde" : "Boa noite"));


$meses = [
    "janeiro",
    "fevereiro",
    "março",
    "abril",
    "maio",
    "junho",
    "julho",
    "agosto",
    "setembro",
    "outubro",
    "novembro",
    "dezembro"
];
$dataHoje = date("d") . " de " . $meses[(int) date("n") - 1] . " de " . date("Y");

$headerAtivo = $headerAtivo ?? basename($_SERVER["SCRIPT_NAME"]);
?>

<!DOCTYPE html>
<html lang="pt-BR" data-status="<?= htmlspecialchars($perfil) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($titulo) ?> | Devisate Construções</title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/imgs/logo.png">

    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700&family=Barlow:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/variaveis.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/painel.css">
    <?php if ($cssExtra): ?>
        <?php foreach ($cssExtra as $css): ?>
            <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/<?= $css ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    <script>
        const BASE_URL = <?= json_encode(BASE_URL) ?>;
    </script>
</head>

<body>

    <header class="topo-site" id="topo">
        <div class="topo-conteudo">

            <a href="<?= BASE_URL ?>/pages/user/home.php" class="logo" aria-label="Devisate Construções - início">
                <img src="<?= BASE_URL ?>/assets/imgs/logo.png" alt="" class="logo-img">
                <div class="logo-texto">
                    <strong>DEVISATE</strong>
                    <small>CONSTRUÇÕES</small>
                </div>
                <span class="demo-badge">DEMO-SITE</span>
            </a>

            <nav class="menu" id="menu" aria-label="Menu principal">
                <?php foreach ($itens as [$texto, $arquivo]): ?>
                    <a href="<?= BASE_URL ?>/pages/<?= $arquivo ?>"
                        <?= str_contains($arquivo, $headerAtivo) ? 'class="ativo" aria-current="page"' : "" ?>>
                        <?= $texto ?>

                    </a>
                <?php endforeach; ?>
            </nav>

            <span class="data"><?= $dataHoje ?></span>

            <div class="usuario">
                <div class="usuario-info">
                    <strong><?= htmlspecialchars($usuario["nome"]) ?></strong>
                    <span><?= htmlspecialchars($perfil) ?></span>
                </div>

                <a href="<?= BASE_URL ?>/actions/auth/logout.php" class="botao-sair">Sair</a>

                <button id="btn-troca">
                    <img id="img-troca" src="<?= BASE_URL ?>/assets/imgs/light_mode.png" alt="">
                </button>
            </div>

            <button type="button" id="botao-menu" class="botao-menu">
                <img id="img-menu" src="<?= BASE_URL ?>/assets/imgs/menu_off.png" alt="">
            </button>

        </div>
    </header>

    <main class="conteudo-pagina">