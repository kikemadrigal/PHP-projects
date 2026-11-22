<?php
/*
    id int not null auto_increment,
    number_note varchar(10) not null,
    number_expedient_act varchar(9),
    type_act enum ("PM","GR","IC"),
    file varchar(255),
    primary key (id)
*/

class Act implements JsonSerializable{

    private int $id_act;
    private string $number_note;
    private string $number_expedient_act;
    private String $type_act;
    private string $file;

    public function __construct(int $id_act, string $number_note, string $number_expedient_act, string $type_act, string $file){
        $this->id_act=$id_act;
        $this->number_note=$number_note;
        $this->number_expedient_act=$number_expedient_act;
        $this->type_act=$type_act;
        $this->file=$file;
    }

    public function getIdAct(){
        return $this->id_act;
    }
    public function setIdAct($id_act){
        $this->id_act=$id_act;
    }
    public function getNumber_note(){
        return $this->number_note;
    }
    public function setNumber_note($number_note){
        $this->number_note=$number_note;
    }
    public function getNumber_expedient_act(){
        return $this->number_expedient_act;
    }
    public function setNumber_expedient_act($number_expedient_act){
        $this->number_expedient_act=$number_expedient_act;
    }
    public function getType_act(){
        return $this->type_act;
    }
    public function setType_act($type_act){
        $this->type_act=$type_act;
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