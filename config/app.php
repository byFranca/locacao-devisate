<?php
$raizDoProjeto = dirname(__DIR__);
# esse BASE_URL funciona se a pasta estiver localizada no 'www' do laragon 
# ou no 'htdocs' do xampp
# caso queira rodar ele em uma pasta raiz diferente, adicione aqui ou apenas comente o 'if'
# e descomente a parte comentada a baixo

# espero ter ajudado :)

if($raizDoProjeto === "C:\laragon\www\locacao-devisate" || $raizDoProjeto === 'C:\xampp\htdocs\locacao-devisate' ){
    define("BASE_URL", "/locacao-devisate");
}else{
    define("BASE_URL", "");
}

# define("BASE_URL", "/locacao-devisate");

ini_set("session.use_strict_mode", "1");
ini_set("session.cookie_httponly", "1");
ini_set("session.cookie_samesite", "Lax");

