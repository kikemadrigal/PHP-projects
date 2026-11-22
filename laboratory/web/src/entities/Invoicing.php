<?php
namespace Tipolisto\Lab\entities;
use JsonSerializable;
/*
    id int,
    number_note int not null,
    created_at date,
    recorded enum ("yes","no"),
    file varchar(255),
    primary key(id)
*/

class Invoicing implements JsonSerializable{

    private int $id;
    private string $number_note;
    private string $created_at;
    private string $recorded;
    private string $file;

    public function __construct(int $id, string $number_note, string $created_at, string $recorded, string $file){
        $this->id=$id;
        $this->number_note=$number_note;
        $this->created_at=$created_at;
        $this->recorded=$recorded;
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
    public function getCreated_at(){
        return $this->created_at;
    }
    public function setCreated_at($created_at){
        $this->created_at=$created_at;
    }
    public function getRecorded(){
        return $this->recorded;
    }
    public function setRecorded($recorded){
        $this->recorded=$recorded;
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