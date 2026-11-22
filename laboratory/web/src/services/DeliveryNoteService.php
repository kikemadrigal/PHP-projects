<?php
namespace Tipolisto\Lab\services;
use tipolisto\Lab\entities\DeliveryNote;


class DeliveryNoteService{
    //creamos el patrón singletón para crear una instancia automáticamente de la clase DeliveryNoteService
    private static $instance = null;
    public static function getInstance(){
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function GetAllDelliveryNotes(){
        return null;
    }


    
}