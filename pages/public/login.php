<?php
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../includes/csrf.php";

$mensagens = [
    "1"            => "E-mail ou senha inválidos.",
    "vazio"        => "Preencha todos os campos!",
    "csrf"         => "Sessão expirada. Tente novamente.",
    "bloqueado"    => "Muitas tentativas de login. Aguarde alguns minutos e tente de novo.",
    "desconectado" => "Você saiu da sua conta."
];

$cadastroDeuBom = isset($_GET["cadastro"]) && $_GET["cadastro"] === "ok";
$emailDigitado  = isset($_GET["email"]) ? (string) $_GET["email"] : "";

//$_SESSION["login_tentativas"] = 0; -> pro cabaço que bloquear o login no teste, apaga esse comentario e da um f5 que volta
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Devisate Construções | Locação de equipamentos para obras</title>
    <meta name="description" content="Locação de equipamentos com segurança, disponibilidade e acompanhamento em um só lugar.">
    <link rel="canonical" href="https://byfranca.helioho.st/">

    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/imgs/logo.png">
    <meta property="og:title" content="Devisate Construções | Locação de equipamentos para obras">
    <meta property="og:description" content="Locação de equipamentos com segurança, disponibilidade e acompanhamento em um só lugar.">
    <meta property="og:image" content="https://byfranca.helioho.st/assets/imgs/logo.png">
    <meta property="og:url" content="https://byfranca.helioho.st/">
    <meta property="og:type" content="website">

    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700&family=Barlow:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/variaveis.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/login.css">
</head>

<body>

    <main class="pagina">

        <?php require __DIR__ . "/../../includes/painel_marca.php"; ?>

        <section class="lado-direito">

            <div style="background: #f59e0b; color: #000; text-align: center; padding: 8px; font-weight: bold; font-size: 14px;">
                DEMO SITE — Academic / Educational Project (Fictional Company)
            </div>

            <div class="conteudo">

                <h1>Bem-vindo de volta.</h1>
                <p class="subtitulo">Acesse sua conta para acompanhar locações e manter sua obra em movimento.</p>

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
                        <label for="email">E-mail *</label>
                        <input type="email" id="email" name="email" placeholder="Digite seu e-mail"
                            value="<?= htmlspecialchars($emailDigitado) ?>" required>
                    </div>

                    <div class="campo">
                        <label for="senha">Senha *</label>
                        <div class="senha-olho">
                            <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
                            <button type="button" id="ver-senha" aria-label="Mostrar senha">
                                <img id="img-olho" src="../assets/imgs/visibility_off.png" alt="">
                            </button>
                        </div>
                    </div>


                    <button type="submit" class="botao">
                        <svg class="icone" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                        Entrar na plataforma
                    </button>

                </form>


                <p class="link-conta">
                    Ainda não tem uma conta?
                    <a href="<?= BASE_URL ?>/pages/public/cadastro.php">Criar minha conta</a>
                </p>

            </div>

            <footer class="rodape">
                © <?= date("Y") ?> Devisate Construções • <a href="#">Privacidade</a> • <a href="#">Termos de uso</a>
            </footer>

        </section>

    </main>

    <script src="<?= BASE_URL ?>/assets/js/login.js"></script>

</body>

</html>