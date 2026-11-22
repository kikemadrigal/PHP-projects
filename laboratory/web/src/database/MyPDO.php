<?php
namespace Tipolisto\Lab\database;

use PDO;
use PDOException;
use InvalidArgumentException;   
class MyPDO {
    private string $host;
    private string $db;
    private string $user;
    private string $password;
    private string $charset;
    

    public function __construct() {
        $this->host = SERVER;
        $this->db = DATABASE;
        $this->user = USER;
        $this->password = PASSWORD;
        $this->charset = 'utf8mb4';       
    }

    public function connect() {
        try {
            $connection = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                //PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $pdo = new PDO($connection, $this->user, $this->password, $options);
            return $pdo;
        } catch (PDOException $e) {
            //throw new PDOException($e->getMessage(), (int)$e->getCode());
            throw $e;
        }
    }
     public function get(string $table, int $id):mixed{
        $db = new MyPDO();
        $pdo = $db->connect();
        if (!preg_match('/\A[a-zA-Z_][a-zA-Z0-9_]*\z/', $table)) {
            throw new InvalidArgumentException('Nombre de tabla no válido');
        }
        $stmt = $pdo->prepare("SELECT * FROM `{$table}` WHERE id = :id");
        //$stmt->execute(['id' => $id]);
        //$result = $stmt->fetch(PDO::FETCH_ASSOC);
        //return $stmt;
        $array = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $array[] = $row;
        }
        return $array[0] ?? null;
    }

    public function getAll(string $table="notes"):mixed {
        $db = new MyPDO();
        $pdo = $db->connect();
        $stmt = $pdo->query("SELECT * FROM ".$table);
        $array = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $array[] = $row;
        }
        return $array;
    }
}