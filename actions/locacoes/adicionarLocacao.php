<?php
require_once __DIR__ . "/../../includes/auth.php";
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";
require_once __DIR__ . "/../../repositories/LocacoesRepository.php";

$paginaAnterior = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL . "/pages/home.php";

function urlStatus($pagina, $codigo)
{
    $separador = (strpos($pagina, '?') === false) ? '?' : '&';
    return $pagina . $separador . "status=" . $codigo;
}

function pegar($chave)
{
    $valor = $_POST[$chave] ?? "";
    return is_string($valor) ? $valor : "";
}

function lerData($texto)
{
    $data = DateTime::createFromFormat("!Y-m-d", $texto);
    return ($data && $data->format("Y-m-d") === $texto) ? $data : null;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: " . urlStatus($paginaAnterior, "method"));
    exit;
}

$idUsuario = $_SESSION["usuario"]["id"];
$idEquipamento = filter_var(pegar("id_equipamento"), FILTER_VALIDATE_INT);
$quantidade = filter_var(pegar("quantidade"), FILTER_VALIDATE_INT);
$dataInicio = lerData(pegar("data_inicio"));
$dataFim = lerData(pegar("data_prevista_devolucao"));
$hoje = new DateTime("today");


$logradouroObra = pegar("local_obra");
$cidade = pegar("cidade_obra");
$estado = pegar("estado");
$observacao = pegar("observacao");

$idEquipamentoRepository = new EquipamentoRepository();
[$precoEquipamento, $quantidadeEquipamento] = $idEquipamentoRepository->pegarPrecoEQuantidade($idEquipamento);
if (!$precoEquipamento) {
    header("Location: " . urlStatus($paginaAnterior, "semId"));
    exit;
}

if (!$dataInicio || !$dataFim || $dataInicio <= $hoje || $dataFim <= $dataInicio) {
    header("Location: " . urlStatus($paginaAnterior, "date"));
    exit;
}

$diferencaDias = $dataInicio->diff($dataFim)->days;
$total = $precoEquipamento * $quantidade * $diferencaDias;

if ($quantidade > $quantidadeEquipamento || $quantidade <= 0) {
    header("Location: " . urlStatus($paginaAnterior, "quantidade"));
    exit;
}

$localObra = $logradouroObra . ", " . $cidade . ", " . $estado;

try {
    $locacoesRepository = new LocacoesRepository();
    $locacoesRepository->add(
        $idUsuario,
        $idEquipamento,
        $quantidade,
        $dataInicio->format("Y-m-d"),
        $dataFim->format("Y-m-d"),
        $precoEquipamento,
        round($total, 2),
        $localObra,
        $observacao === "" ? null : $observacao
    );

    header("Location: " . urlStatus($paginaAnterior, "sucesso"));
    exit;
} catch (PDOException $e) {
    error_log("ERRO: " . $e->getMessage());
    header("Location: " . urlStatus($paginaAnterior, "banco"));
    exit;
}
