<?php
namespace Tipolisto\Lab\controllers;

use Tipolisto\Lab\models\ActModel;
use Tipolisto\Lab\controllers\BaseController;
use Exception;
/*
require_once __DIR__ . '/../models/ActModel.php';
require_once __DIR__ . '/../providers/ActProvider.php';
require_once __DIR__ . '/../utils/responseMethod.php';
*/


class ActController extends BaseController{
    //Vamos a saber si se está haciendo un get, post , put o delete para poder hacer la acción correspondiente
    //private $requesMethod;
    private ActModel $actModel;
    /*private static $instance = null;
    public static function getInstance(){
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }*/

    public function __construct() {
        parent::__construct();
        $this->actModel = new ActModel();
    }

    public function index(){
        $this->view->param = $this->getAllActsCaseFromDB();
        //var_dump($this->view->param);
        $this->view->render("acts/index");    
    }

    /*public function handleRequest() {
        $this->requesMethod = $_SERVER['REQUEST_METHOD'];
        switch ($this->requesMethod) {
            case 'GET':
                $this->getAllActsCase();
                break;
            default:
                //print json_encode(['message' => 'Método no permitido']);
                //http_response_code(405);
                ResponseMethod::printError(400);
                break;
        }
    }*/

    // Mtehod cases
    private function getAllActsCase() {
        //$this->getAllActsFromArray();
        $this->getAllActsCaseFromDB();
    }

    // Private methods
    /*private function getAllActsFromArray() {
        try{
            $acts = ActProvider::GetAllDelliveryActs();
            if((gettype($acts) === 'array') && is_array($acts)){
                if(count($acts) > 0){
                     ResponseMethod::printJSON("SUCCESS",$acts);
                }else{
                     ResponseMethod::printJSON('No se encontraron albaranes');
                }
            }
        }catch(Exception $e){
            ResponseMethod::printError(500,'Error al obtener los albaranes: ' . $e->getMessage());
        }
    }*/

    private function getAllActsCaseFromDB(){
        try{
            $acts = $this->actModel->GetAll();
            if((gettype($acts) === 'array') && is_array($acts)){
                if(count($acts) > 0){
                    return $acts;
                }
            }
        }catch(Exception $e){
            $e->getMessage();

        }
        return null;        
    }

}