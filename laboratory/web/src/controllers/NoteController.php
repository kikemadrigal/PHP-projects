<?php
namespace Tipolisto\Lab\controllers;

use Tipolisto\Lab\models\NoteModel;
use Tipolisto\Lab\controllers\BaseController;
use Exception;
/*
require_once __DIR__ . '/../models/NoteModel.php';
require_once __DIR__ . '/../providers/NoteProvider.php';
require_once __DIR__ . '/../utils/responseMethod.php';
*/


class NoteController extends BaseController{
    //Vamos a saber si se está haciendo un get, post , put o delete para poder hacer la acción correspondiente
    //private $requesMethod;
    private NoteModel $noteModel;
    /*private static $instance = null;
    public static function getInstance(){
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }*/

    public function __construct() {
        parent::__construct();
        $this->noteModel = new NoteModel();
    }

    public function index(){
        $this->view->param = $this->getAllNotesCaseFromDB();
        //var_dump($this->view->param);
        $this->view->render("notes/index");    
    }
    public function show(string $id){
        $this->view->param = $this->noteModel->getNote(intval($id));
        $this->view->render("notes/show");
    }
    /*public function handleRequest() {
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
    }*/

    // Mtehod cases
    private function getAllNotesCase() {
        //$this->getAllNotesFromArray();
        $this->getAllNotesCaseFromDB();
    }

    

    // Private methods




    /*private function getAllNotesFromArray() {
        try{
            $notes = NoteProvider::GetAllDelliveryNotes();
            if((gettype($notes) === 'array') && is_array($notes)){
                if(count($notes) > 0){
                     ResponseMethod::printJSON("SUCCESS",$notes);
                }else{
                     ResponseMethod::printJSON('No se encontraron albaranes');
                }
            }
        }catch(Exception $e){
            ResponseMethod::printError(500,'Error al obtener los albaranes: ' . $e->getMessage());
        }
    }*/

    private function getAllNotesCaseFromDB(){
        try{
            $notes = $this->noteModel->GetAll();
            if((gettype($notes) === 'array') && is_array($notes)){
                if(count($notes) > 0){
                    return $notes;
                }
            }
        }catch(Exception $e){
            $e->getMessage();

        }
        return null;        
    }

}