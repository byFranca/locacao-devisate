<?php
require_once __DIR__ . "/../../config/app.php";
require_once __DIR__ . "/../../includes/csrf.php";

$mensagens = [
    "vazio"     => "Preencha todos os campos",
    "senha"     => "A senha deve ter mais de 8 caracteres",
    "confirma"  => "As senhas não são iguais",
    "documento" => "Insira um CPF/CNPJ válido",
    "email"     => "Insira um e-mail válido",
    "estado"    => "Selecione um estado válido",
    "csrf"      => "Sessão expirada. Tente novamente",
    "duplicado" => "Já existe uma conta com este e-mail ou CPF/CNPJ",
    "falha"     => "Não foi possível criar a sua conta agora, perdaum"
];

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

    <title>Cadastro de usuario | Locação de equipamentos para obras</title>
    <meta name="description" content="Locação de equipamentos com segurança, disponibilidade e acompanhamento em um só lugar.">
    <link rel="canonical" href="https://byfranca.helioho.st/">

    <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/imgs/logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700&family=Barlow:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/variaveis.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/login.css">
</head>

<body>

    <main class="pagina">

        <?php require __DIR__ . "/../../includes/painel_marca.php"; ?>

        <section class="lado-direito">


            <div class="conteudo larga">

                <h1>Criar conta</h1>
                <p class="subtitulo">Preencha seus dados para alugar equipamentos.</p>

                <?php if (isset($_GET["erro"])): ?>
                    <?php $chave = (string) $_GET["erro"]; ?>
                    <p class="erro"><?= htmlspecialchars($mensagens[$chave] ?? "Ocorreu um erro inesperado.") ?></p>
                <?php endif; ?>

                <form action="<?= BASE_URL ?>/actions/cadastro_action.php" method="POST">

                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

                    <h2>Acesso</h2>

                    <div class="linha">
                        <div class="campo">
                            <label for="primeiro_nome">Primeiro nome *</label>
                            <input type="text" id="primeiro_nome" name="primeiro_nome" maxlength="120" required>
                        </div>

                        <div class="campo">
                            <label for="ultimo_nome">Último nome *</label>
                            <input type="text" id="ultimo_nome" name="ultimo_nome" maxlength="120" required>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="email">E-mail *</label>
                        <input type="email" id="email" name="email" maxlength="120" required>
                    </div>

                    <div class="linha">
                        <div class="campo">
                            <label for="senha">Senha *</label>
                            <input type="password" id="senha" name="senha" minlength="8" required>
                            <span class="dica">Mínimo de 8 caracteres.</span>
                        </div>

                        <div class="campo">
                            <label for="confirmar_senha">Confirmar senha *</label>
                            <input type="password" id="confirmar_senha" name="confirmar_senha" required>
                        </div>
                    </div>

                    <h2>Dados do cliente</h2>

                    <div class="linha">
                        <div class="campo">
                            <label for="cpf_cnpj">CPF ou CNPJ *</label>
                            <input type="text" id="cpf_cnpj" name="cpf_cnpj" maxlength="18" placeholder="Somente números" required>
                        </div>

                        <div class="campo">
                            <label for="telefone">Telefone *</label>
                            <input type="tel" id="telefone" name="telefone" maxlength="15" placeholder="(00) 00000-0000" required>
                        </div>
                    </div>

                    <div class="campo campo-destaque">
                        <label for="cep">CEP *</label>
                        <input type="text" id="cep" name="cep" maxlength="9" placeholder="00000-000" inputmode="numeric" autocomplete="postal-code" required>
                        <span class="dica">Digite o CEP para preencher o endereço automaticamente.</span>
                    </div>

                    <div class="linha">
                        <div class="campo endereco_rua">
                            <label for="endereco_rua">Endereço *</label>
                            <input type="text" id="endereco_rua" name="endereco_rua" maxlength="190" placeholder="Rua, avenida..." required>
                        </div>

                        <div class="campo endereco_numero">
                            <label for="endereco_numero">Número *</label>
                            <input type="text" id="endereco_numero" name="endereco_numero" maxlength="8" placeholder="n°267" required>
                        </div>
                    </div>

                    <div class="linha">
                        <div class="campo">
                            <label for="cidade">Cidade *</label>
                            <input type="text" id="cidade" name="cidade" maxlength="80" required>
                        </div>

                        <div class="campo">
                            <label for="estado">Estado *</label>
                            <select id="estado" name="estado" required>
                                <option value="">Selecione</option>
                                <?php foreach ($estados as $uf): ?>
                                    <option value="<?= $uf ?>"><?= $uf ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="botao">
                        <svg class="icone" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                        Criar minha conta
                    </button>

                </form>

                <p class="link-conta">
                    Já tem conta?
                    <a href="<?= BASE_URL ?>/pages/public/login.php">Entrar</a>
                </p>

            </div>

            <footer class="rodape">
                © <?= date("Y") ?> Devisate Construções • <a href="#">Privacidade</a> • <a href="#">Termos de uso</a>
            </footer>

        </section>

    </main>
    
    <script src="<?= BASE_URL ?>/assets/js/pegarCep.js"></script>
    <script src="<?= BASE_URL ?>/assets/js/cadastro.js"></script>
</body>

</html>