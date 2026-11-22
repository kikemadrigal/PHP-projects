<?php
require_once __DIR__ . '/../models/noteModel.php';
require_once __DIR__ . '/../utils/responseMethod.php';

class NoteController {
    //Vamos a saber si se está haciendo un get, post , put o delete para poder hacer la acción correspondiente
    private $requesMethod;
    private NoteModel $NoteModel;
    private static $instance = null;
    public static function getInstance(){
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->NoteModel = new NoteModel();
    }

    public function handleRequest() {
        $this->requesMethod = $_SERVER['REQUEST_METHOD'];
        switch ($this->requesMethod) {
            case 'GET':
                $this->getAllNotesCase();
                break;
            default:
                //print json_encode(['message' => 'Método no permitido']);
                //http_response_code(405);
                ResponseMethod::printError(400);
                break;
        }
    }

    // Mtehod cases
    public function getAllNotesCase() {
        //$this->getAllNotesFromArray();
        $this->getAllNotesCaseFromDB();
    }

    private function getAllNotesCaseFromDB(){
        try{
            $notes = $this->NoteModel->GetAll("notes");
            if((gettype($notes) === 'array') && is_array($notes)){
                if(count($notes) > 0){
                    //http_response_code(200);
                    //print json_encode($Notes);
                    ResponseMethod::printJSON("SUCCESS",$notes);
                }else{
                    //http_response_code(404);
                    //print json_encode(['message' => 'No se encontraron albaranes']);
                    ResponseMethod::printJSON('No se encontraron albaranes');
                }
            }
        }catch(Exception $e){
            //http_response_code(500);
            print json_encode(['message' => 'Error al obtener los albaranes: ' . $e->getMessage()]);
            //ResponseMethod::printError(500,'Error al obtener los albaranes: ' . $e->getMessage());
        }
        //echo "estamos dentro";
    }

}