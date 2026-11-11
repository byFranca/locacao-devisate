<?php
http_response_code(404);
require_once __DIR__ . "/../../config/app.php";
$paginaAnterior = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL . "/pages/user/home.php";

$paginaAnterior = preg_replace('/([?&])erro=[^&]*&?/', '$1', $paginaAnterior);
$paginaAnterior = rtrim($paginaAnterior, '?&');

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Página não encontrada | Devisate Construções</title>

    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700&family=Barlow:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/imgs/logo.png">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/variaveis.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/erros.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/login.css">
</head>

<body class="pagina-erro">

    <main class="caixa-erro">
        <div class="erro-pg">

            <div class="codigo-erro">404</div>
            <h1>Página não encontrada</h1>
            <img src="<?= BASE_URL ?>/assets/imgs/b.png" alt="">
            <p class="texto-erro">O endereço que você tentou acessar não existe ou foi movido.</p>
            <a href="<?= $paginaAnterior ?>" class="botao">Voltar</a>
        </div>

    </main>

</body>

</html>