<?php

class Conexao
{
    private static $instancia = null;

    private $host = "";
    private $port = "";
    private $user = "";
    private $dbname = "";
    private $password = "";

    private $dbh;

    private function __construct()
    {
        try {
            $this->dbh = new PDO(
                "mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset=utf8mb4",
                $this->user,
                $this->password
            );
            $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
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