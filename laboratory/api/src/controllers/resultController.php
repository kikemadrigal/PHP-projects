<?php
require_once __DIR__ . '/../models/resultModel.php';
require_once __DIR__ . '/../utils/responseMethod.php';
class ResultController {
    //Vamos a saber si se está haciendo un get, post , put o delete para poder hacer la acción correspondiente
    private $requesMethod;
    private resultModel $resultModel;
    private static $instance = null;
    public static function getInstance(){
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->resultModel = new resultModel();
    }
    public function getAllResultsCase() {
        $this->getAllResultsCaseFromDB();
    }

    private function getAllResultsCaseFromDB(){
        try{
            $results = $this->resultModel->getAll("results");
            if((gettype($results) === 'array') && is_array($results)){
                if(count($results) > 0){
                    ResponseMethod::printJSON("SUCCESS",$results);
                }else{
                    ResponseMethod::printJSON('results not found');
                }
            }
        }catch(Exception $e){
            //print json_encode(['message' => 'Error: ' . $e->getMessage()]);
           ResponseMethod::printError(500,'Error al obtener los albaranes: ' . $e->getMessage());
        }
    }

}