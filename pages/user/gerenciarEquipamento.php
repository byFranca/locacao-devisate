<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../includes/csrf.php";
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";
require_once __DIR__ . "/../../repositories/MarcaRepository.php";
require_once __DIR__ . "/../../repositories/CategoriaRepository.php";

$id = $_GET["id"] ?? null;

$categoriaRepository = new CategoriaRepository();
$marcaRepository = new MarcaRepository();
$marcas = $marcaRepository->buscarTodas();
$categorias = $categoriaRepository->buscarTodas();

$repository = new EquipamentoRepository();
$equipamento = $id ? $repository->buscarPorId($id) : null;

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
    'ativo' => $equipamento['ativo'] ?? '',
    'id_categoria' => $equipamento['id_categoria'] ?? '',
    'categoria' => $equipamento['categoria'] ?? '',
    'id_marca' => $equipamento['id_marca'] ?? '',
    'marca' => $equipamento['marca'] ?? '',
    'imagem' => $equipamento['imagem'] ?? ''
];


$cssExtra = [
    "gerenciar.css","equipamento.css"
];

require_once __DIR__ . "/../../includes/header.php";
?>
<div class="cabecalho-pagina">
    <div>
        <p class="etiqueta">GESTÃO DE EQUIPAMENTOS</p>
        <h1><?= htmlspecialchars($infoEquipamento['h1']) ?></h1>
        <p class="subtitulo"><?= htmlspecialchars($infoEquipamento['sub']) ?></p>
    </div>
    <a href="<?= BASE_URL ?>/pages/user/catalogo.php" class="btn-voltar">Voltar ao catálogo</a>
</div>

<div class="container">

    <form class="gerenciar" method="post" action="">
    <div class="card">
    <div class="text">
            <h2>Identificação</h2>
            <p>Campos obrigatórios sinalizados com asterisco.</p>
        </div>

        <div class="campo">
            <label for="">Nome do equipamento *</label>
            <input type="text">
        </div>
        <div class="campos">
            <div class="campo">
                <label for="marca">Marca</label>
                <select id="marca" name="marca">
                     <option value="" disabled selected>Selecione uma opção...</option>
                    <?php

                    if ($marcas):
                        foreach ($marcas as $marca): ?>
                            <option value="<?= htmlspecialchars($marca["id_marca"]) ?>"><?= htmlspecialchars($marca["nome"]) ?> </option>
                    <?php endforeach;
                    endif; ?>
                </select>
            </div>
            <div class="campo">
                <label for="categoria">Categoria</label>
                <select id="categoria" name="categoria">
                     <option value="" disabled selected>Selecione uma opção...</option>
                    <?php

                    if ($categorias):

                        foreach ($categorias as $categoria): ?>
                            <option value="<?= htmlspecialchars($categoria["id_categoria"]) ?>"><?= htmlspecialchars($categoria["nome"]) ?> </option>
                    <?php endforeach;
                    endif; ?>
                </select>
            </div>
        </div>
        <div class="campo">
            <label for="">Modelo *</label>
            <input type="text">
        </div>
        <div class="campo">
            <label for="">Descrição *</label>
            <input type="text">
        </div>
    </div>

        <div class="card">
    <div class="text">
            <h2>Especificações e valores</h2>
        </div>

        <div class="campo">
            <label for="">Capacidade *</label>
            <input type="text">
        </div>
        
        <div class="campo">
            <label for="">Motor *</label>
            <input type="text">
        </div>
        <div class="campo">
            <label for="">Preço por dia (R$) *</label>
            <input type="text">
        </div>
    </div>
    <div class="card">
    <div class="text">
            <h2>Estoque e publicação</h2>
        </div>

        <div class="campo">
            <label for="">Quantidade total *</label>
            <input type="text">
        </div>
        
        <div class="campo">
            <label for="">Quantidade disponível *</label>
            <input type="text">
        </div>
        <div class="campo">
            <label for="">Status</label>
            <select id="categoria" name="categoria">
                <option value="1">Ativo</option>
                <option value="0">Inativo</option>
            </select>
        </div>
    </div>

    </form>
    <div class="column">

    </div>
</div>
<?php require_once __DIR__ . "/../../includes/footer.php"; ?>