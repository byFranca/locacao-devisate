<?php

if (!isset($cargo)) {
    http_response_code(403);
    header("Location:" . BASE_URL . "/pages/errors/403.php");
    exit;
}

$dados = [
    "status" => "admin"
];