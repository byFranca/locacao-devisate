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
$dados["locacoesPorCategoria"] = $locacoesRepository->locacoesPorCategoria();
$dados["faturamentoPorMes"] = $locacoesRepository->faturamentoPorMes();

# mano, aqui tem os principais dados, decide ai qual vc vai usar pra fazer os graficos
# se precisar de mais algum me avisa que eu faço

