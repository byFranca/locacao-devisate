<?php
require_once __DIR__ . "/../../includes/auth.php";
exigirPerfil(["ADMIN"]);

$titulo = "Usuarios";
$cssExtra = [
    "usuarios.css"
];

require_once __DIR__ . "/../../repositories/UsuarioRepository.php";
$usuarioRepository = new UsuarioRepository();
$usuarios = $usuarioRepository->bucarTodos();

function formatarDocumento($documento)
{
    $documento = preg_replace('/\D/', '', $documento);

    if (strlen($documento) == 11) {
        // CPF: 000.000.000-00
        return preg_replace(
            '/(\d{3})(\d{3})(\d{3})(\d{2})/',
            '$1.$2.$3-$4',
            $documento
        );
    }

    if (strlen($documento) == 14) {
        // CNPJ: 00.000.000/0000-00
        return preg_replace(
            '/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/',
            '$1.$2.$3/$4-$5',
            $documento
        );
    }

    return $documento;
}


require_once __DIR__ . "/../../includes/header.php";
?>

<div class="cabecalho-pagina">
    <div>
        <p class="etiqueta">Gestão de usuarios</p>
        <h1>usuarios</h1>
        <p class="subtitulo">Cadastros, contatos e situação comercial de quem constrói com a Devisate.</p>
    </div>

    <a href="<?= BASE_URL ?>/pages/cliente_novo.php" class="botao">
        <svg class="icone" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 5v14M5 12h14" />
        </svg>
        Adicionar cliente
    </a>
</div>


<section class="cartoes-resumo">

    <article class="cartao">
        <p class="cartao-titulo">usuarios cadastrados</p>
        <p class="cartao-numero"><?= count($usuarios) ?></p>
        <p class="cartao-nota">Total de pessoas no sistema</p>
    </article>

    <article class="cartao">
        <p class="cartao-titulo">Cadastros ativos</p>
        <p class="cartao-numero"><?= $usuarios[1]["total_ativos"] ?></p>
        <p class="cartao-nota">Pessoas ativas</p>
    </article>

    <!-- a classe "atraso" deixa o cartão em laranja -->
    <article class="cartao atraso">
        <p class="cartao-titulo">Gerentes</p>
        <p class="cartao-numero"><?= $usuarios[1]["total_gerentes"] ?></p>
    </article>

</section>

<!-- ========== Busca e filtros (GET) ========== -->
<form action="<?= BASE_URL ?>/pages/admin/usuarios.php" method="GET" class="barra-filtros">

    <div class="busca">
        <svg class="icone" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path d="M20 20l-4-4" />
        </svg>
        <input type="search" name="busca" placeholder="Buscar cliente, CPF / CNPJ ou empresa" aria-label="Buscar cliente">
    </div>

    <select name="tipo" class="seletor" aria-label="Tipo de cliente" onchange="this.form.submit()">
        <option value="">Todos os tipos</option>
        <option value="pf">Pessoa física</option>
        <option value="pj">Pessoa jurídica</option>
    </select>

    <select name="status" class="seletor" aria-label="Situação do cadastro" onchange="this.form.submit()">
        <option value="todos">Todos</option>
        <option value="ativos">Ativos</option>
        <option value="inativos">Inativos</option>
    </select>

</form>

<!-- ========== Tabela ========== -->
<section class="tabela-card">
    <div class="tabela-rodape">
        <span><?= count($usuarios) ?></span>
    </div>

    <?php if (empty($usuarios)): ?>
        <p class="sem-resultados">Nenhum equipamento encontrado.</p>
    <?php else: ?>

        <div class="tabela-rolagem">
            <table class="tabela">

                <thead>
                    <tr>
                        <th scope="col">Cliente / empresa</th>
                        <th scope="col">CPF / CNPJ</th>
                        <th scope="col">Contato</th>
                        <th scope="col">Cidade</th>
                        <th scope="col">Status</th>
                        <th scope="col">perfil</th>
                        <th scope="col">Ações</th>
                    </tr>
                </thead>

                <tbody>

                    <!-- ===== LINHA (repete para cada cliente) ===== -->
                    <?php if ($usuarios):
                        foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td data-label="nome">
                                    <strong class="cliente-nome"><?= htmlspecialchars($usuario["nome"] ?? "") ?></strong>
                                </td>
                                <td data-label="documento"><?= htmlspecialchars(formatarDocumento($usuario["documento"]) ?? "") ?></td>
                                <td data-label="contato">
                                    <span class="contato-email"><?= htmlspecialchars($usuario["email"] ?? "") ?></span>
                                    <span class="contato-telefone"><?= htmlspecialchars($usuario["telefone"] ?? "") ?></span>
                                </td>
                                <td data-label="cidade"><?= htmlspecialchars($usuario["cidade"] ?? "") ?>/<?= htmlspecialchars($usuario["estado"] ?? "") ?></td>
                                <td data-label="status"><span class="status <?= htmlspecialchars($usuario["ativo"] == 1 ? "ativo" : "inativo" ?? "ativo") ?>"><?= htmlspecialchars($usuario["ativo"] == 1 ? "ATIVO" : "INATIVO" ?? "")  ?></span></td>
                                <td data-label="perfil" class="perfil <?= htmlspecialchars(strtolower($usuario["perfil"])) ?>"><?= htmlspecialchars($usuario["perfil"] ?? "") ?></td>
                                <td data-label="acoes" class="acoes">
                                    <a href="<?= BASE_URL ?>/pages/usuario_editar.php?id=<?= htmlspecialchars($usuario["id_usuario"]) ?>">Editar</a>
                                    <span class="separador">·</span>
                                    <a href="<?= BASE_URL ?>/pages/usuario.php?id=<?= htmlspecialchars($usuario["id_usuario"]) ?>">Detalhes
                                        <svg class="icone pequeno" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M7 17L17 7M8 7h9v9" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                    <?php endforeach;
                    endif; ?>
                    <!-- ===== fim da linha ===== -->

                </tbody>

            </table>
        </div>
    <?php endif; ?>

</section>


<?php require_once __DIR__ . "/../../includes/footer.php"; ?>