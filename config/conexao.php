<?php

class Conexao
{
    private static $instancia = null;

    private $dbh;

    private function __construct(){
        $env = parse_ini_file(__DIR__ . "/../.env");

        $host     = $env["DB_HOST"];
        $port     = $env["DB_PORT"];
        $user     = $env["DB_USER"];
        $dbname   = $env["DB_NAME"];
        $password = $env["DB_PASS"];

    
        try {
            $this->dbh = new PDO(
                "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
                $user,
                $password
            );
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "deu bom";
        } catch (PDOException $e) {
            die("Erro de conexão " . $e->getMessage());
        }
    }

    public static function getInstancia()
    {
        if (self::$instancia === null) {
            self::$instancia = new Conexao();
        }
        return self::$instancia->dbh;
    }
}