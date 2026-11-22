<?php
require_once __DIR__ . '/../models/laboratoryModel.php';
require_once __DIR__ . '/../utils/responseMethod.php';
class LaboratoryController {
    //Vamos a saber si se está haciendo un get, post , put o delete para poder hacer la acción correspondiente
    private $requesMethod;
    private LaboratoryModel $laboratoryModel;
    private static $instance = null;
    public static function getInstance(){
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->laboratoryModel = new LaboratoryModel();
    }
    public function getAllLaboratoriesCase() {
        $this->getAllLaboratoriesCaseFromDB();
    }

    private function getAllLaboratoriesCaseFromDB(){
        try{
            $laboratories = $this->laboratoryModel->getAll("laboratories");
            if((gettype($laboratories) === 'array') && is_array($laboratories)){
                if(count($laboratories) > 0){
                    ResponseMethod::printJSON("SUCCESS",$laboratories);
                }else{
                    ResponseMethod::printJSON('users not found');
                }
            }
        }catch(Exception $e){
            print json_encode(['message' => 'Error: ' . $e->getMessage()]);
           //ResponseMethod::printError(500,'Error al obtener los albaranes: ' . $e->getMessage());
        }
    }

}