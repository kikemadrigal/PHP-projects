<?php
namespace Tipolisto\Lab\entities;
use JsonSerializable;
/*
    id int auto_increment,
    name varchar(15),
    address varchar(255),
    sector varchar(255),
    created_at timestamp
*/
class Laboratory implements JsonSerializable{
    public int $id;
    public string $name;
    public string $address;
    public string $sector;
    public string $created_at;

    public function __construct(int $id, string $name, string $address, string $sector, string $created_at){
        $this->id=$id;
        $this->name=$name;
        $this->address=$address;
        $this->sector=$sector;
        $this->created_at=$created_at;
    }
    public function getId():int{
        return $this->id;
    }
    public function getName():string{
        return $this->name;
    }
    public function setId($id):void{
        $this->id=$id;
    }
    public function setName($name):void{
        $this->name=$name;    
    }
    public function getAddress():string{
        return $this->address;
    }
    public function setAddress($address):void{
        $this->address=$address;
    }
    public function getSector():string{
        return $this->sector;
    }
    public function setSector($sector):void{
        $this->sector=$sector;
    }
    public function getCreatedAt():string{
        return $this->created_at;
    }
    public function setCreatedAt($created_at):void{
        $this->created_at=$created_at;
    }

    public function jsonSerialize(): mixed{
        return get_object_vars($this);
    }
}