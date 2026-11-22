<?php
namespace Tipolisto\Lab\entities;
use JsonSerializable;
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

class User  implements JsonSerializable{
    public int $id;
    public string $name;
    public string $user_name;
    public string $email;
    public string $password_hash;
    public string $role;
    public bool $is_active;
    public string $created_at;

    public function __construct(int $id, string $name, string $user_name, string $email, string $password_hash, string $role, bool $is_active, string $created_at)
    {
       $this->id=$id;
       $this->name=$name;
       $this->user_name=$user_name;
       $this->email=$email;
       $this->password_hash=$password_hash;
       $this->role=$role;
       $this->is_active=$is_active;
       $this->created_at=$created_at;
    }
    
    public function getId(){
        return $this->id;
    }

    public function setId($id){
        $this->id=$id;
    }

    public function getName(){
        return $this->name;
    }

    public function setName($name){
        $this->name=$name;
    }

    public function getUserName(){
        return $this->user_name;
    }

    public function setUserName($user_name){
        $this->user_name=$user_name;
    }

    public function getEmail(){
        return $this->email;
    }

    public function setEmail($email){
        $this->email=$email;
    }

    public function getPassword_hash(){
        return $this->password_hash;
    }

    public function setPassword_hash($password_hash){
        $this->password_hash=$password_hash;
    }

    public function getRole(){
        return $this->role;
    }

    public function setRole($role){
        $this->role=$role;
    }

    public function getIs_active(){
        return $this->is_active;
    }

    public function setIs_active($is_active){
        $this->is_active=$is_active;
    }

    public function getCreated_at(){
        return $this->created_at;
    }

    public function setCreated_at($created_at){
        $this->created_at=$created_at;
    }



    public function jsonSerialize(): mixed{
        return get_object_vars($this);
    }
}