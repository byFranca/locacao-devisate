<?php

require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/csrf.php";
require_once __DIR__ . "/../../repositories/ClienteRepository.php";


$ehAdmin = $_SESSION["usuario"]["perfil"] == "ADMIN" || $_SESSION["usuario"]["perfil"] == "SUPER-ADMIN";
$id = ($ehAdmin ? (isset($_GET["id"]) ? $_GET["id"] : $_SESSION["usuario"]["id"]) : $_SESSION["usuario"]["id"]);

$repository = new ClienteRepository();

$erros = [];
$sucesso = "";

$user = $repository->pegarDadosPorIdUsuario($id);

if (!$user) {
    die("Usuário não encontrado.");
}

// Valores iniciais do formulário
$dados = [
    'nome' => $user['nome'] ?? '',
    'email' => $user['email'] ?? '',
    'cpf_cnpj' => $user['cpf_cnpj'] ?? '',
    'telefone' => $user['telefone'] ?? '',
    'cep' => $user['cep'] ?? '',
    'endereco' => $user['endereco'] ?? '',
    'cidade' => $user['cidade'] ?? '',
    'estado' => $user['estado'] ?? ''
];


$mensagens = [
    "method" => "Requisição inválida.",
    "token" => "Token de segurança inválido. Tente novamente.",
    "campos" => "Preencha nome, e-mail, CPF/CNPJ e telefone.",
    "email" => "Informe um e-mail válido.",
    "documento" => "CPF/CNPJ inválido.",
    "cep" => "O CEP deve ter 8 números.",
    "estado" => "Use a sigla do estado, ex.: SP.",
    "usuario" => "Usuário não encontrado.",
    "banco" => "Não foi possível salvar. Verifique se o e-mail ou CPF/CNPJ já está cadastrado."
];

$status = $_GET["status"] ?? "";
if (is_string($status) && isset($mensagens[$status])) {
    $erros[] = $mensagens[$status];
}

if (isset($_SESSION["form_perfil"]) && $_SESSION["form_perfil"]["id"] === (int) $id) {
    $dados = $_SESSION["form_perfil"]["dados"];
    unset($_SESSION["form_perfil"]);
}

$cssExtra = [
    "equipamento.css",
    "perfil.css"
];

require_once __DIR__ . "/../../includes/header.php";

?>

<div class="cabecalho-pagina">
    <div>
        <p class="etiqueta">Sua obra, em movimento</p>
        <h1>Editar perfil</h1>
        <p class="subtitulo">Atualize suas informações pessoais e de contato.</p>
    </div>

    <a href="<?= BASE_URL ?>/pages/user/perfil.php"
        class="btn-voltar">
        Voltar
    </a>
</div>

<div class="container ">

    <div class="card">



        <?php if (!empty($erros)): ?>
            <div class="mensagem-erro">
                <?php foreach ($erros as $erro): ?>
                    <p><?= htmlspecialchars($erro) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>/actions/usuarios/atualizarPerfil.php" class="formulario-perfil">
            <input type="hidden" name="id" value="<?= (int) $id ?>">
            <h3>Dados cadastrais</h3>

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(csrfToken()) ?>">

            <div class="grupo-formulario">
                <label for="nome">Nome completo:</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    value="<?= htmlspecialchars($dados['nome']) ?>"
                    maxlength="120"
                    required>
            </div>

            <div class="grupo-formulario">
                <label for="email">E-mail:</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($dados['email']) ?>"
                    maxlength="120"
                    required>
            </div>

            <div class="grupo-formulario">
                <label for="cpf_cnpj">CPF/CNPJ:</label>
                <input
                    type="text"
                    id="cpf_cnpj"
                    name="cpf_cnpj"
                    value="<?= htmlspecialchars($dados['cpf_cnpj']) ?>"
                    maxlength="18"
                    required>
            </div>

            <div class="grupo-formulario">
                <label for="telefone">Telefone:</label>
                <input
                    type="text"
                    id="telefone"
                    name="telefone"
                    value="<?= htmlspecialchars($dados['telefone']) ?>"
                    required>
            </div>

            <h3>Endereço</h3>

            <div class="grupo-formulario">
                <label for="cep">CEP:</label>
                <input
                    type="text"
                    id="cep"
                    name="cep"
                    value="<?= htmlspecialchars($dados['cep']) ?>"
                    maxlength="9">
            </div>

            <div class="grupo-formulario">
                <label for="endereco">Endereço:</label>
                <input
                    type="text"
                    id="endereco"
                    name="endereco"
                    value="<?= htmlspecialchars($dados['endereco']) ?>">
            </div>

            <div class="grupo-formulario">
                <label for="cidade">Cidade:</label>
                <input
                    type="text"
                    id="cidade"
                    name="cidade"
                    value="<?= htmlspecialchars($dados['cidade']) ?>">
            </div>

            <div class="grupo-formulario">
                <label for="estado">Estado:</label>
                <input
                    type="text"
                    id="estado"
                    name="estado"
                    value="<?= htmlspecialchars($dados['estado']) ?>"
                    maxlength="2">
            </div>

            <div class="acoes-formulario">

                <a href="<?= BASE_URL ?>/pages/user/perfil.php"
                    class="botao-secundario">
                    Cancelar
                </a>

                <button type="submit" class="botao-secundario btn-voltar">
                    Salvar alterações
                </button>

            </div>

        </form>

    </div>

</div>
<script src="<?= BASE_URL ?>/assets/js/perfil.js"></script>
<?php require_once __DIR__ . "/../../includes/footer.php"; ?>