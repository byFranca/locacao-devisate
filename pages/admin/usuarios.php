<?php
require_once __DIR__ . "/../../includes/auth.php";
exigirPerfil(["ADMIN", "SUPER-ADMIN"]);

$titulo = "Usuarios";
$cssExtra = [
    "usuarios.css"
];

require_once __DIR__ . "/../../repositories/UsuarioRepository.php";

$filtro = [
    "busca" => $_GET["busca"] ?? "",
    "tipo" => $_GET["tipo"] ?? "",
    "ativo" => $_GET["ativo"] ?? "",
];

$optTipos = [
    "pf" => "Pessoa física",
    "pj" => "Pessoa juridica"
];

$optAtivos = [
    "1" => "Ativos",
    "0" => "Inativos"
];

$getBusca = $_GET["busca"] ?? "";
$getTipo = $_GET["tipo"] ?? "";
$getAtivo = $_GET["ativo"] ?? "";

$usuarioRepository = new UsuarioRepository();
$usuarios = $usuarioRepository->filtrar($filtro);
$dados = $usuarioRepository->pegarDados();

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

<?php $status = $_GET["mudar"] ?? "";
if ($status == "ok"): ?>
    <p class="alerta-sucesso">Perfil alterado com sucesso!!</p>
<?php endif; ?>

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
        <p class="cartao-numero"><?= $dados["total_usuarios"] ?></p>
        <p class="cartao-nota">Total de pessoas no sistema</p>
    </article>

    <article class="cartao">
        <p class="cartao-titulo">Cadastros ativos</p>
        <p class="cartao-numero"><?= $dados["total_ativos"] ?? "0" ?></p>
        <p class="cartao-nota">Pessoas ativas</p>
    </article>

    <!-- a classe "atraso" deixa o cartão em laranja -->
    <article class="cartao atraso">
        <p class="cartao-titulo">Gerentes</p>
        <p class="cartao-numero"><?= $dados["total_gerentes"] ?? "0" ?></p>
    </article>

</section>

<!-- ========== Busca e filtros (GET) ========== -->
<form action="<?= BASE_URL ?>/pages/admin/usuarios.php" method="GET" class="barra-filtros">

    <div class="busca">
        <svg class="icone" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path d="M20 20l-4-4" />
        </svg>
        <input type="search" name="busca" placeholder="Buscar cliente, CPF / CNPJ ou empresa" aria-label="Buscar cliente" value="<?= htmlspecialchars($getBusca) ?>">
    </div>

    <select name="tipo" class="seletor" aria-label="Tipo de cliente" onchange="this.form.submit()">
        <?php if ($getTipo !== "" && ($getTipo == "pf" || $getTipo == "pj")): ?>
            <option value="<?= htmlspecialchars($getTipo) ?>"><?= htmlspecialchars($optTipos[$getTipo]) ?></option>
        <?php endif; ?>
        <option value="">Todos os tipos</option>
        <option value="pf">Pessoa física</option>
        <option value="pj">Pessoa jurídica</option>
    </select>

    <select name="ativo" class="seletor" aria-label="Situação do cadastro" onchange="this.form.submit()">
        <?php if ($getAtivo !== "" && ($getAtivo == "1" || $getAtivo == "0")): ?>
            <option value="<?= htmlspecialchars($getAtivo) ?>"><?= htmlspecialchars($optAtivos[$getAtivo]) ?></option>
        <?php endif; ?>
        <option value="">Todos</option>
        <option value="1">Ativos</option>
        <option value="0">Inativos</option>
    </select>

</form>

<!-- ========== Tabela ========== -->
<section class="tabela-card">
    <div class="tabela-rodape">
        <span><?= count($usuarios) ?></span>
    </div>

    <?php if (empty($usuarios)): ?>
        <p class="sem-resultados">Nenhum usuario encontrdo.</p>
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
                                    <?php if ($usuario["perfil"] !== "SUPER-ADMIN"): ?>
                                        <button
                                            type="button"
                                            class="botao-editar-perfil"
                                            data-id="<?= (int) $usuario["id_usuario"] ?>"
                                            data-nome="<?= htmlspecialchars($usuario["nome"], ENT_QUOTES, "UTF-8") ?>"
                                            data-perfil="<?= htmlspecialchars($usuario["perfil"], ENT_QUOTES, "UTF-8") ?>"
                                            data-ativo="<?= htmlspecialchars($usuario["ativo"], ENT_QUOTES, "UTF-8") ?>">

                                            Editar perfil
                                        </button>


                                        <a href="<?= BASE_URL ?>/pages/usuario.php?id=<?= htmlspecialchars($usuario["id_usuario"]) ?>">Detalhes
                                            <svg class="icone pequeno" viewBox="0 0 24 24" aria-hidden="true">
                                                <path d="M7 17L17 7M8 7h9v9" />
                                            </svg>
                                        </a>
                                    <?php endif; ?>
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


<dialog id="modalPerfil" class="modal-perfil">
    <form action="<?= BASE_URL ?>/actions/alterar_perfil_action.php"
        method="POST">

        <input type="hidden" name="id_usuario" id="idUsuario">

        <div class="modal-cabecalho">
            <div>
                <p class="etiqueta">GESTÃO DE ACESSOS</p>
                <h2>Alterar perfil</h2>
            </div>

            <button type="button"
                id="fecharModal"
                aria-label="Fechar janela">
                X
            </button>
        </div>

        <p>
            Escolha o perfil que será atribuído a
            <strong id="nomeUsuario"></strong>.
        </p>

        <label for="perfil">Novo perfil</label>

        <select name="perfil" id="perfil" required>
            <option value="CLIENTE">Cliente</option>
            <option value="GERENTE">Gerente</option>
            <option value="ADMIN">Administrador</option>
        </select>

        <select name="ativo" id="ativo">
            <option value="1">ATIVO</option>
            <option value="0">INATIVO</option>
        </select>

        <p class="modal-aviso" id="avisoPerfil" hidden>
            Atenção: este perfil concede acesso administrativo ao sistema.
        </p>

        <div class="modal-acoes">
            <button type="button" id="cancelarModal">
                Cancelar
            </button>

            <button type="submit">
                Salvar alterações
            </button>
        </div>
    </form>
</dialog>

<script src="<?= BASE_URL ?>/assets/js/janelaUsuarios.js" defer></script>
<?php require_once __DIR__ . "/../../includes/footer.php"; ?>