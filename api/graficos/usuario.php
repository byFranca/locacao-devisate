<?php
if (!isset($cargo)) {
    http_response_code(403);
    header("Location:" . BASE_URL . "/pages/errors/403.php");
    exit;
}

$idUsuario = $_SESSION["usuario"]["id"];

require_once __DIR__ . "/../../repositories/LocacoesRepository.php";

$locacoesRepository = new LocacoesRepository();

$dados["situacaoLocacoesUsuario"] = $locacoesRepository->situacaoLocacoesUsuario($idUsuario);
$dados["gastoPorCategoria"] = $locacoesRepository->gastoPorCategoria($idUsuario);
$dados["gastosPorMes"] = $locacoesRepository->gastosPorMes($idUsuario);
$dados["locacoesPorMesUsuario"] = $locacoesRepository->locacoesPorMesUsuario($idUsuario);
$dados["gastosPorLocacaoUsuario"] = $locacoesRepository->gastosPorLocacaoUsuario($idUsuario);