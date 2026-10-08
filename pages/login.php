<?php
require_once __DIR__ . "/../config/conexao.php";
require_once __DIR__ . "/../config/app.php";
require_once __DIR__ . "/../repositories/UsuarioRepository.php";


?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Devisate Construções</title>

    <link rel="stylesheet" href="<?= BASE_URL ?> /assets/css/login.css">
</head>

<body>

    <main class="pagina-login">

        <section class="login-container">

            <header class="login-header">
                <img 
                    src="../assets/imgs/logo.png" 
                    alt="Logo da Devisate Construções"
                    class="logo"
                >

                <h1>Bem-vindo!</h1>
                <p>Entre na sua conta para continuar.</p>
            </header>

            <form action="../actions/login_action.php" method="POST"  class="form-login">

                <div class="campo">
                    <label for="email">E-mail</label>

                    <input 
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Digite seu e-mail"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="senha">Senha</label>

                    <input 
                        type="password"
                        id="senha"
                        name="senha"
                        placeholder="Digite sua senha"
                        required
                    >
                </div>

                <button type="submit" class="botao-entrar">
                    Entrar
                </button>

            </form>

        </section>

    </main>

</body>

</html>