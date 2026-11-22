<?php
namespace Tipolisto\Lab\models;
use Tipolisto\Lab\database\MyPDO;
use Tipolisto\Lab\entities\User;
use PDO;
/*
	id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(120) NOT NULL,
    user_name varchar(255) NOT NULL,
	email VARCHAR(150) NOT NULL UNIQUE,
	password_hash VARCHAR(255) NOT NULL,
	role ENUM('administrador', 'tecnico', 'revisor') NOT NULL DEFAULT 'tecnico',
	is_active BOOLEAN NOT NULL DEFAULT TRUE,
	created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
*/
class AuthModel extends MyPDO{

    public function __construct(){
        parent::__construct();
    }


    public function check_login(string $user_name, string $password_hash):mixed{
        $db = new MyPDO();
        $pdo = $db->connect();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE user_name = :user_name AND password_hash = :password_hash");
        $stmt->execute(
            [
                'user_name' => $user_name, 
                'password_hash' => hash('sha256', $password_hash)
            ]);

        $array=$stmt->fetch(PDO::FETCH_ASSOC);
        if(!$array){
            return null;
        }
        $user = AuthModel::createFromArray($array);
        return $user;
    }


    public function createFromArray($array):User{
        $user=new User($array['id'], $array['name'], $array['user_name'], $array['email'], $array['password_hash'], $array['role'], $array['is_active'], $array['created_at']);
        return $user;
    }
}