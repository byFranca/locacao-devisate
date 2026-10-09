<?php
require_once __DIR__ . "/../config/app.php";
require_once __DIR__ . "/../includes/csrf.php";

$mensagens = [
    "1"            => "E-mail ou senha inválidos.",
    "vazio"        => "Preencha todos os campos!",
    "csrf"         => "Sessão expirada. Tente novamente.",
    "bloqueado"    => "Muitas tentativas de login. Aguarde alguns minutos e tente de novo.",
    "desconectado" => "Você saiu da sua conta."
];

$cadastroDeuBom = isset($_GET["cadastro"]) && $_GET["cadastro"] === "ok";
$emailDigitado  = isset($_GET["email"]) ? (string) $_GET["email"] : "";
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Devisate Construções</title>

    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700&family=Barlow:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/login.css">
</head>

<body>

    <main class="card">

        <header class="topo">
            <img src="<?= BASE_URL ?>/assets/imgs/logo.png" alt="Logo da Devisate Construções" class="logo">

            <h1>Bem-vindo!</h1>
            <p>Entre na sua conta para continuar.</p>
        </header>

        <?php if ($cadastroDeuBom): ?>
            <p class="sucesso">Conta criada! Entre com seu e-mail e senha.</p>
        <?php endif; ?>

        <?php if (isset($_GET["erro"])): ?>
            <?php $chave = (string) $_GET["erro"]; ?>
            <p class="erro"><?= htmlspecialchars($mensagens[$chave] ?? "Ocorreu um erro inesperado.") ?></p>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/actions/login_action.php" method="POST">

            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

            <div class="campo">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="Digite seu e-mail"
                       value="<?= htmlspecialchars($emailDigitado) ?>" required>
            </div>

            <div class="campo">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
            </div>

            <button type="submit" class="botao">Entrar</button>

        </form>

        <p class="rodape">
            Ainda não tem conta? <a href="<?= BASE_URL ?>/pages/cadastro.php">Criar conta</a>
        </p>

    </main>

</body>

</html>
