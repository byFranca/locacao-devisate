<?php
require_once __DIR__ . "/config/app.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION["usuario"])) {
    header("Location: " . BASE_URL . "/pages/home.php");
    exit;
}

header("Location: " . BASE_URL . "/pages/login.php");
exit;
