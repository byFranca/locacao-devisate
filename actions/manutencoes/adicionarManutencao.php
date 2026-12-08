<?php
require_once __DIR__ . "/comum.php";

$idEquipamento = filter_var(pegar("id_equipamento"), FILTER_VALIDATE_INT);
$quantidade = filter_var(pegar("quantidade"), FILTER_VALIDATE_INT);
$tipo = pegar("tipo");
$descricao = pegar("descricao");
$data = pegar("data_agendada");
$iniciarAgora = pegar("iniciar_agora") === "1";

$dataValida = DateTime::createFromFormat("Y-m-d", $data);

if (!$idEquipamento || $idEquipamento < 0 || !$quantidade || $quantidade < 1
    || !in_array($tipo, ["CORRETIVA", "PREVENTIVA"], true)
    || !$dataValida || $dataValida->format("Y-m-d") !== $data
    || mb_strlen($descricao) > 255) {
    voltar("campos");
}

try {
    $repository = new ManutencaoRepository();
    $id = $repository->adicionar($idEquipamento, $quantidade, $tipo, $descricao ?: null, $data);

    if ($iniciarAgora && !$repository->iniciar($id)) {
        voltar("ocupado");
    }

    voltar("sucessoAdicionar");
} catch (PDOException $e) {
    error_log($e->getMessage());
    voltar("banco");
}
