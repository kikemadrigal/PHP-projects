<?php
//namespace Tipolisto\lab\databse;

//use PDO;
//use PDOException;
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
            print "Error connecting to database: " . $e->getMessage();
        }
    }

    public function get(string $table, int $id):mixed{
        $db = new MyPDO();
        $pdo = $db->connect();
        $stmt = $pdo->prepare("SELECT * FROM :table WHERE id=:id");
        $stmt->execute(
            [
                'table'=>$table,
                'id'=>$id
            ]);
        $array=$stmt->fetch(PDO::FETCH_ASSOC);
        return $array;
    }

    public function getAll(string $table):mixed {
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