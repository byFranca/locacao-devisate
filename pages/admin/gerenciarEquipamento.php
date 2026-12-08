<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/csrf.php";
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";
require_once __DIR__ . "/../../repositories/MarcaRepository.php";
require_once __DIR__ . "/../../repositories/CategoriaRepository.php";
exigirPerfil(["ADMIN", "SUPER-ADMIN", "GERENTE"]);
$mensagensErro = [
    "vazio" => "Preencha todos os campos obrigatórios.",
    "tamanho" => "Algum campo passou do tamanho máximo.",
    "descricao" => "A descrição pode ter no máximo 250 caracteres.",
    "status" => "Status inválido.",
    "preco" => "O preço não pode ser negativo.",
    "estoque" => "As quantidades precisam ser números inteiros não negativos.",
    "disponivel" => "A quantidade disponível não pode ser maior que o total.",
    "banco" => "Erro ao inserir dados no banco. Tente novamente em alguns instantes"
];

$erro = $_GET["erro"] ?? "";
$mensagemErro = $mensagensErro[$erro] ?? "";

$id = $_GET["id"] ?? null;
if($id){
    exigirPerfil(["ADMIN", "SUPER-ADMIN"]);
}

$categoriaRepository = new CategoriaRepository();
$marcaRepository = new MarcaRepository();
$marcas = $marcaRepository->buscarTodas();
$categorias = $categoriaRepository->buscarTodas();

$repository = new EquipamentoRepository();
$equipamento = $id ? $repository->buscarPorId($id) : null;


if ($id && !$equipamento) {
    header("Location: " . BASE_URL . "/pages/user/catalogo.php");
    exit;
}

$infoEquipamento = [
    'h1' => $equipamento == null ? 'Adicionar equipamento' : 'Editar equipamento',
    'sub' => $equipamento == null ? 'Cadastre um novo modelo e defina suas condições de locação.' : $equipamento['nome'],
    'id_equipamento' => $equipamento['id_equipamento'] ?? '',
    'nome' => $equipamento['nome'] ?? '',
    'descricao' => $equipamento['descricao'] ?? '',
    'modelo' => $equipamento['modelo'] ?? '',
    'motor' => $equipamento['motor'] ?? '',
    'preco_dia' => $equipamento['preco_dia'] ?? '',
    'preco_promocao' => $equipamento['preco_promocao'] ?? '',
    'total' => $equipamento['total'] ?? '',
    'disponivel' => $equipamento['disponivel'] ?? '',
    'ativo' => $equipamento['ativo'] ?? 1,
    'id_categoria' => $equipamento['id_categoria'] ?? '',
    'id_marca' => $equipamento['id_marca'] ?? '',
    'imagem' => $equipamento['imagem'] ?? ''
];

$cssExtra = [
    "gerenciar.css",
    "equipamento.css"
];

$headerAtivo = "catalogo";

require_once __DIR__ . "/../../includes/header.php";
?>

<?php if ($mensagemErro !== ""): ?>
    <div class="mensagem errado"><?= htmlspecialchars($mensagemErro) ?></div>
<?php endif; ?>
<div class="cabecalho-pagina">
    <div>
        <p class="etiqueta">GESTÃO DE EQUIPAMENTOS</p>
        <h1><?= htmlspecialchars($infoEquipamento['h1']) ?></h1>
        <p class="subtitulo"><?= htmlspecialchars($infoEquipamento['sub']) ?></p>
    </div>
    <a href="<?= BASE_URL ?>/pages/user/catalogo.php" class="btn-voltar">Voltar ao catálogo</a>
</div>

<div class="form-wrap">
    <!-- ATENÇÃO: ajuste o caminho da action e a função do CSRF -->
    <form class="gerenciar" method="post" novalidate enctype="multipart/form-data"
        action="<?= BASE_URL ?>/actions/equipamentos/gerenciarEquipamento.php">

        <input type="hidden" name="id_equipamento" value="<?= htmlspecialchars($infoEquipamento['id_equipamento']) ?>">

        <!-- Coluna esquerda -->
        <div class="card">
            <div class="card-titulo">
                <h2>Identificação</h2>
                <p>Campos obrigatórios sinalizados com asterisco.</p>
            </div>

            <div class="campo">
                <label for="nome">Nome do equipamento *</label>
                <input type="text" id="nome" name="nome" required maxlength="150"
                    value="<?= htmlspecialchars($infoEquipamento['nome']) ?>">
            </div>

            <div class="campos">
                <div class="campo">
                    <label for="id_marca">Marca *</label>
                    <select id="id_marca" name="id_marca" required>
                        <option value="" disabled <?= $infoEquipamento['id_marca'] === '' ? 'selected' : '' ?>>Selecione...</option>
                        <?php if ($marcas): foreach ($marcas as $marca): ?>
                                <option value="<?= htmlspecialchars($marca['id_marca']) ?>"
                                    <?= $marca['id_marca'] == $infoEquipamento['id_marca'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($marca['nome']) ?>
                                </option>
                        <?php endforeach;
                        endif; ?>
                    </select>
                </div>

                <div class="campo">
                    <label for="id_categoria">Categoria *</label>
                    <select id="id_categoria" name="id_categoria" required>
                        <option value="" disabled <?= $infoEquipamento['id_categoria'] === '' ? 'selected' : '' ?>>Selecione...</option>
                        <?php if ($categorias): foreach ($categorias as $categoria): ?>
                                <option value="<?= htmlspecialchars($categoria['id_categoria']) ?>"
                                    <?= $categoria['id_categoria'] == $infoEquipamento['id_categoria'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($categoria['nome']) ?>
                                </option>
                        <?php endforeach;
                        endif; ?>
                    </select>
                </div>
            </div>

            <div class="campo">
                <label for="modelo">Modelo *</label>
                <input type="text" id="modelo" name="modelo" required maxlength="100"
                    value="<?= htmlspecialchars($infoEquipamento['modelo']) ?>">
            </div>

            <div class="campo">
                <label for="descricao">Descrição *</label>
                <textarea id="descricao" name="descricao" maxlength="250" required rows="5"><?= htmlspecialchars($infoEquipamento['descricao']) ?></textarea>
            </div>
        </div>

        <!-- Coluna direita -->
        <div class="coluna-lateral">

            <div class="card">
                <div class="card-titulo">
                    <h2>Especificações e valores</h2>
                </div>

                <div class="campo">
                    <label for="motor">Motor *</label>
                    <input type="text" id="motor" name="motor" required maxlength="100"
                        value="<?= htmlspecialchars($infoEquipamento['motor']) ?>">
                </div>

                <div class="campos">
                    <div class="campo">
                        <label for="preco_dia">Preço por dia (R$) *</label>
                        <input type="number" id="preco_dia" name="preco_dia" required step="0.01" min="0"
                            value="<?= htmlspecialchars($infoEquipamento['preco_dia']) ?>">
                    </div>

                    <!-- <div class="campo">
                        <label for="preco_promocao">Preço promocional (R$)</label>
                        <input type="number" id="preco_promocao" name="preco_promocao" step="0.01" min="0"
                            value=" htmlspecialchars($infoEquipamento['preco_promocao']) ">
                    </div> -->
                </div>
            </div>

            <div class="card">
                <div class="card-titulo">
                    <h2>Estoque e publicação</h2>
                </div>

                <div class="campos">
                    <div class="campo">
                        <label for="total">Quantidade total *</label>
                        <input type="number" id="total" name="total" required min="0"
                            value="<?= htmlspecialchars($infoEquipamento['total']) ?>">
                    </div>

                    <div class="campo">
                        <label for="disponivel">Quantidade disponível *</label>
                        <input type="number" id="disponivel" name="disponivel" required min="0"
                            value="<?= htmlspecialchars($infoEquipamento['disponivel']) ?>">
                    </div>
                </div>

                <div class="campos">
                    <div class="campo">
                        <label for="ativo">Status</label>
                        <select id="ativo" name="ativo">
                            <option value="1" <?= (string)$infoEquipamento['ativo'] === '1' ? 'selected' : '' ?>>Ativo</option>
                            <option value="0" <?= (string)$infoEquipamento['ativo'] === '0' ? 'selected' : '' ?>>Inativo</option>
                        </select>
                    </div>

                    <!-- <div class="campo">
                        <label for="imagem">Imagem</label>
                        <input type="file" id="imagem" name="imagem" accept="image/*">
                    </div> -->

                    <!-- essa parte so quendo eu tievr com paciencia para subir imagem por aqui -->
                </div>
            </div>

        </div>

        <!-- Barra de ações (linha inteira embaixo) -->
        <div class="acoes-form">
            <a href="<?= BASE_URL ?>/pages/user/catalogo.php" class="btn-voltar">Cancelar</a>
            <button id="btn-enviar" type="submit" class="btn-salvar">
                <?= $equipamento ? 'Salvar alterações' : 'Cadastrar equipamento' ?>
            </button>
        </div>

    </form>
</div>

<script src="<?= BASE_URL ?>/assets/js/gerenciarEquipamento.js"></script>
<?php require_once __DIR__ . "/../../includes/footer.php"; ?>