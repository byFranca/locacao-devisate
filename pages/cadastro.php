<?php
require_once __DIR__ . "/../config/app.php";

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Criar conta | Devisate Construções</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/cadastro.css">
</head>

<body>
    <main class="cadastro">

        <aside class="marca">
            <div class="marca__conteudo">
                <p class="marca__nome">Devisate Construções</p>
                <p class="marca__titulo">O equipamento certo para a sua obra</p>
                <ul class="marca__lista">
                    <li>Escolha o equipamento, a quantidade e o período da locação.</li>
                    <li>Veja a disponibilidade antes de alugar.</li>
                    <li>Acompanhe prazos e status das suas locações no seu perfil.</li>
                </ul>
            </div>
            <div class="marca__fita" aria-hidden="true"></div>
        </aside>

        <section class="formulario">
            <div class="formulario__caixa">
                <h1 class="formulario__titulo">Criar conta</h1>
                <p class="formulario__intro">Preencha seus dados para alugar equipamentos.</p>

                <form id="form-cadastro" action="<?= BASE_URL ?>/actions/cadastro_action.php" method="POST">

                    <fieldset class="grupo">
                        <legend>Acesso</legend>
                        <div class="campos">
                            <div class="campo campo--largo">
                                <label for="nome">Nome completo ou razão social</label>
                                <input type="text" id="nome" name="nome" maxlength="120"
                                    autocomplete="name" required>
                            </div>

                            <div class="campo campo--largo">
                                <label for="email">E-mail</label>
                                <input type="email" id="email" name="email" maxlength="120"
                                    autocomplete="email" required>
                            </div>

                            <div class="campo">
                                <label for="senha">Senha</label>
                                <input type="password" id="senha" name="senha" minlength="8"
                                    autocomplete="new-password" aria-describedby="dica-senha" required>
                                <p class="campo__dica" id="dica-senha">Mínimo de 8 caracteres.</p>
                            </div>

                            <div class="campo">
                                <label for="confirmar_senha">Confirmar senha</label>
                                <input type="password" id="confirmar_senha" name="confirmar_senha"
                                    autocomplete="new-password" required>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="grupo">
                        <legend>Dados do cliente</legend>
                        <div class="campos">
                            <div class="campo">
                                <label for="cpf_cnpj">CPF ou CNPJ</label>
                                <input type="text" id="cpf_cnpj" name="cpf_cnpj" inputmode="numeric"
                                    maxlength="18" placeholder="Somente números" required>
                            </div>

                            <div class="campo">
                                <label for="telefone">Telefone</label>
                                <input type="tel" id="telefone" name="telefone" maxlength="15"
                                    autocomplete="tel-national" placeholder="(00) 00000-0000">
                            </div>

                            <div class="campo campo--largo">
                                <label for="endereco">Endereço</label>
                                <input type="text" id="endereco" name="endereco" maxlength="200"
                                    autocomplete="street-address" placeholder="Rua, número e complemento">
                            </div>

                            <div class="campo">
                                <label for="cidade">Cidade</label>
                                <input type="text" id="cidade" name="cidade" maxlength="80"
                                    autocomplete="address-level2">
                            </div>

                            <div class="campo">
                                <label for="estado">Estado</label>
                                <select id="estado" name="estado" autocomplete="address-level1">
                                    <option value="">Selecione</option>
                                    <?php
                                    $ufs = [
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
                                    foreach ($ufs as $uf): ?>
                                        <option value="<?= $uf ?>"><?= $uf ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </fieldset>

                    <button type="submit" class="botao">Criar conta</button>
                </form>

                <p class="formulario__login">
                    Já tem conta? <a href="<?= BASE_URL ?>/pages/login.php">Entrar</a>
                </p>
            </div>
        </section>

    </main>
</body>

</html>