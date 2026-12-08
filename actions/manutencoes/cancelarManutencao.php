<?php
require_once __DIR__ . "/comum.php";

$id = filter_var(pegar("id_manutencao"), FILTER_VALIDATE_INT);

if (!$id || $id < 0) {
    voltar("vazio");
}

try {
    $repository = new ManutencaoRepository();
    voltar($repository->cancelar($id) ? "sucessoCancelar" : "invalida");
} catch (PDOException $e) {
    error_log($e->getMessage());
    voltar("banco");
}
