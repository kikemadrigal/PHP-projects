<?php
namespace Tipolisto\Lab\entities;
use JsonSerializable;
/*
    id int not null auto_increment,
    number_note varchar(10) not null,
    number_expedient varchar(9),
    type enum ("PM","GR","IC"),
    file varchar(255),
    primary key (id)
*/

class Act implements JsonSerializable{

    private int $id;
    private string $number_note;
    private string $number_expedient;
    private String $type;
    private string $file;

    public function __construct(int $id, string $number_note, string $number_expedient, string $type, string $file){
        $this->id=$id;
        $this->number_note=$number_note;
        $this->number_expedient=$number_expedient;
        $this->type=$type;
        $this->file=$file;
    }

    public function getId(){
        return $this->id;
    }
    public function setId($id){
        $this->id=$id;
    }
    public function getNumber_note(){
        return $this->number_note;
    }
    public function setNumber_note($number_note){
        $this->number_note=$number_note;
    }
    public function getNumber_expedient(){
        return $this->number_expedient;
    }
    public function setNumber_expedient($number_expedient){
        $this->number_expedient=$number_expedient;
    }
    public function getType(){
        return $this->type;
    }
    public function setType($type){
        $this->type=$type;
    }
    public function getFile(){
        return $this->file;
    }
    public function setFile($file){
        $this->file=$file;
    }

    public function jsonSerialize(): mixed{
        return get_object_vars($this);
    }
}