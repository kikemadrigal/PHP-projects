<?php
require_once __DIR__ . '/../models/actModel.php';
require_once __DIR__ . '/../utils/responseMethod.php';

class ActController {
    //Vamos a saber si se está haciendo un get, post , put o delete para poder hacer la acción correspondiente
    private $requesMethod;
    private ActModel $actModel;
    private static $instance = null;
    public static function getInstance(){
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->actModel = new ActModel();
    }

    public function handleRequest() {
        $this->requesMethod = $_SERVER['REQUEST_METHOD'];
        switch ($this->requesMethod) {
            case 'GET':
                $this->getAllActsCase();
                break;
            default:
                ResponseMethod::printError(400);
                break;
        }
    }

    // Mtehod cases
    public function getAllActsCase() {
        $this->getAllActsCaseFromDB();
    }

    // Private methods
    private function getAllActsCaseFromDB(){
        try{
            $acts = $this->actModel->getAll("acts");
            if((gettype($acts) === 'array') && is_array($acts)){
                if(count($acts) > 0){
                    ResponseMethod::printJSON("SUCCESS",$acts);
                }else{
                    ResponseMethod::printJSON('Acts not found');
                }
            }
        }catch(Exception $e){
            print json_encode(['message' => 'Error: ' . $e->getMessage()]);
           //ResponseMethod::printError(500,'Error al obtener los albaranes: ' . $e->getMessage());
        }
    }

}