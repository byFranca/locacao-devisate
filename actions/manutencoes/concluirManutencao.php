<?php
require_once __DIR__ . "/comum.php";

$id = filter_var(pegar("id_manutencao"), FILTER_VALIDATE_INT);
$custo = pegar("custo");

if (!$id || $id < 0) {
    voltar("vazio");
}

if (!is_numeric($custo) || (float) $custo < 0) {
    voltar("custo");
}

try {
    $repository = new ManutencaoRepository();
    voltar($repository->concluir($id, (float) $custo) ? "sucessoConcluir" : "invalida");
} catch (PDOException $e) {
    error_log($e->getMessage());
    voltar("banco");
}
