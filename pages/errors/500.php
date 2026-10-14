<?php
http_response_code(500);
require_once __DIR__ . "/../../config/app.php";

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>sem conexão com o banco | Devisate Construções</title>

    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700&family=Barlow:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/imgs/logo.png">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/variaveis.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/erros.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/login.css">
</head>

<body class="pagina-erro">

    <main class="caixa-erro">
        <div class="erro-pg">

            <div class="codigo-erro">500</div>
            <h1>Algo deu errado, volte mais tarde</h1>
            <img src="<?= BASE_URL ?>/assets/imgs/b.png" alt="">
            <p class="texto-erro">Não conseguimos conectar com o nosso banco de dados </p>
            <a href="<?= BASE_URL ?>/index.php" class="botao">Voltar ao início</a>
        </div>

    </main>

</body>

</html>