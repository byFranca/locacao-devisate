<?php
require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";
require_once __DIR__ . "/../../config/app.php";
$env = parse_ini_file(__DIR__ . "/../../.env");
$apiKey = $env['IMGBB_KEY'];
$paginaAnterior = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : BASE_URL . "/pages/user/home.php";

$paginaAnterior = preg_replace('/([?&])erro=[^&]*&?/', '$1', $paginaAnterior);
$paginaAnterior = rtrim($paginaAnterior, '?&');


function urlStatus($pagina, $codigo)
{
    $separador = (strpos($pagina, '?') === false) ? '?' : '&';
    return $pagina . $separador . "status=" . $codigo;
}

$id = $_POST['id'];

if (
    !isset($_FILES["imagem"]) ||
    $_FILES["imagem"]["error"] !== UPLOAD_ERR_OK
) {
    header("Location: " . urlStatus($paginaAnterior, "noImage"));
    exit;
}

$arquivo = $_FILES["imagem"]["tmp_name"];

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.imgbb.com/1/upload?key=" . urlencode($apiKey),
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => [
        "image" => new CURLFile($arquivo)
    ],
    CURLOPT_RETURNTRANSFER => true
]);


$resposta = curl_exec($curl);
$erro = curl_error($curl);
$status = curl_getinfo($curl, CURLINFO_HTTP_CODE);


if ($resposta === false || $status < 200 || $status >= 300) {
    error_log("Falha no upload imgbb: " . $erro);
    header("Location: " . urlStatus($paginaAnterior, "uploadFalhou"));
    exit;
}


$dados = json_decode($resposta, true);

if (
    empty($dados["success"]) ||
    empty($dados["data"]["url"])
) {
    header("Location: " . urlStatus($paginaAnterior, "hospedagemFalhou"));
    exit;
}

$urlImagem = $dados["data"]["url"];
if ($urlImagem) {
    $repository = new EquipamentoRepository();
    if (!$repository) {
        header("Location: " . BASE_URL . "/pages/errors/500.php");
        exit;
    }

    $repository->salvarImagem($id, $urlImagem);
}

header("Location: " . urlStatus($paginaAnterior, "sucesso"));
exit;
