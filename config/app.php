<?php
$raizDoProjeto = dirname(__DIR__);
if($raizDoProjeto === "C:\laragon\www\locacao-devisate" || $raizDoProjeto === 'C:\xampp\htdocs\locacao-devisate' ){
    define("BASE_URL", "/locacao-devisate");
}else{
    define("BASE_URL", "");
}

ini_set("session.use_strict_mode", "1");
ini_set("session.cookie_httponly", "1");
ini_set("session.cookie_samesite", "Lax");

