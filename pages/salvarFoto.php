<?php
require_once __DIR__ . "/../repositories/EquipamentoRepository.php";
$env = parse_ini_file(__DIR__ . "/../.env");
$apiKey = $env['IMGBB_KEY'];

$id=$_POST['id'];
if (!isset($_FILES["imagem"]) ||
    $_FILES["imagem"]["error"] !== UPLOAD_ERR_OK) {
    die("Erro ao receber a imagem.");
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
    die("Falha no upload: " . $erro);
}

$dados = json_decode($resposta, true);

if (empty($dados["success"]) ||
    empty($dados["data"]["url"])) {
    die("Não foi possível hospedar a imagem.");
}

$urlImagem = $dados["data"]["url"];
if($urlImagem){
    $repository = new EquipamentoRepository();
    if (!$repository) {
        header("Location: " . BASE_URL . "/pages/errors/500.php");
    }
    
    $repository->salvarImagem($id,$urlImagem);

}


$paginaAnterior = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] :  BASE_URL . "/pages/home.php";
header("Location: " . $paginaAnterior);
exit;
?>