<?php
if (!isset($cargo)) {
    http_response_code(403);
    header("Location:" . BASE_URL . "/pages/errors/403.php");
    exit;
}

require_once __DIR__ . "/../../repositories/EquipamentoRepository.php";
require_once __DIR__ . "/../../repositories/LocacoesRepository.php";
require_once __DIR__ . "/../../repositories/MarcaRepository.php";

$equipamentoRepository = new EquipamentoRepository();
$locacoesRepository = new LocacoesRepository();
$marcaRepository = new MarcaRepository();

$dados["situacaoPorEquipamento"] = $equipamentoRepository->situacaoPorEquipamento();
$dados["promocoesPorEquipamento"] = $equipamentoRepository->promocoesPorEquipamento();

$dados["equipamentosPorMarca"] = $marcaRepository->equipamentosPorMarca();

$dados["locacoesPorMes"] = $locacoesRepository->locacoesPorMes();
$dados["locacoesPorSituacao"] = $locacoesRepository->locacoesPorSituacao();
