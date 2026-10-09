<?php

class Conexao
{
    private static $instancia = null;

    private $dbh;

    private function __construct()
    {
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
                $password,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            error_log("Erro de conexão com o banco: " . $e->getMessage());
            http_response_code(500);
            die("Não foi possível conectar ao banco de dados. Tente novamente mais tarde.");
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
