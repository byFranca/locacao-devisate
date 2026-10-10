<?php
require_once __DIR__ . "/../includes/auth.php";
$user = $_SESSION["usuario"];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel | Devisate Construções</title>
</head>
<body>
    <h1>Seja bem-vindo, <?= htmlspecialchars($user["nome"]) ?>!</h1>
    <p>Perfil: <?= htmlspecialchars($user["perfil"]) ?></p>
    <p><a href="<?= BASE_URL ?>/includes/logout.php">Sair</a></p>
</body>
</html>
