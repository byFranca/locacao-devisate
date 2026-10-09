<?php
require_once __DIR__ . "/../config/app.php";



$estados = [
    "AC",
    "AL",
    "AP",
    "AM",
    "BA",
    "CE",
    "DF",
    "ES",
    "GO",
    "MA",
    "MT",
    "MS",
    "MG",
    "PA",
    "PB",
    "PR",
    "PE",
    "PI",
    "RJ",
    "RN",
    "RS",
    "RO",
    "RR",
    "SC",
    "SP",
    "SE",
    "TO"
];
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Criar conta | Devisate Construções</title>

    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700&family=Barlow:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/login.css">
</head>

<body>

    <main class="card card-grande">

        <header class="topo">
            <img src="<?= BASE_URL ?>/assets/imgs/logo.png" alt="Logo da Devisate Construções" class="logo">

            <h1>Criar conta</h1>
            <p>Preencha seus dados para alugar equipamentos.</p>
        </header>

        <form action="<?= BASE_URL ?>/actions/cadastro_action.php" method="POST">

            <h2>Acesso</h2>

            <div class="linha">
                <div class="campo">
                    <label for="nome">Primeiro nome</label>
                    <input type="text" id="nome" name="nome" maxlength="120" required>
                </div>

                <div class="campo">
                    <label for="nome">Último nome</label>
                    <input type="text" id="nome" name="nome" maxlength="120" required>
                </div>
            </div>

            <div class="campo">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" maxlength="120" required>
            </div>

            <div class="linha">
                <div class="campo">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" minlength="8" required>
                    <span class="dica">Mínimo de 8 caracteres.</span>
                </div>

                <div class="campo">
                    <label for="confirmar_senha">Confirmar senha</label>
                    <input type="password" id="confirmar_senha" name="confirmar_senha" required>
                </div>
            </div>

            <h2>Dados do cliente</h2>

            <div class="linha">
                <div class="campo">
                    <label for="cpf_cnpj">CPF ou CNPJ</label>
                    <input type="text" id="cpf_cnpj" name="cpf_cnpj" maxlength="18" placeholder="Somente números" required>
                </div>

                <div class="campo">
                    <label for="telefone">Telefone</label>
                    <input type="tel" id="telefone" name="telefone" maxlength="15" placeholder="(00) 00000-0000" required>
                </div>
            </div>

            <div class="linha">
                <div class="campo endereco_rua">
                    <label for="endereco">Endereço</label>
                    <input type="text" id="endereco" name="endereco" maxlength="200" placeholder="Rua, avenida..." required>
                </div>
                <div class="campo edereco_numero">
                    <label for="endereco">Numero</label>
                    <input type="text" id="endereco" name="endereco" maxlength="200" placeholder="n°267" required>
                </div>
            </div>

            <div class="linha">
                <div class="campo">
                    <label for="cidade">Cidade</label>
                    <input type="text" id="cidade" name="cidade" maxlength="80" required>
                </div>

                <div class="campo">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado" required>
                        <option value="">Selecione</option>
                        <?php foreach ($estados as $uf): ?>
                            <option value="<?= $uf ?>"><?= $uf ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="botao">Criar conta</button>

        </form>

        <p class="rodape">
            Já tem conta? <a href="<?= BASE_URL ?>/pages/login.php">Entrar</a>
        </p>

    </main>

    <script src="<?= BASE_URL ?>/assets/js/cadastro.js"></script>
</body>

</html>