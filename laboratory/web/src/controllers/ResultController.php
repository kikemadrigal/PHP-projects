<?php
namespace Tipolisto\Lab\controllers;

use Tipolisto\Lab\models\ResultModel;
use Tipolisto\Lab\controllers\BaseController;
use Exception;


class ResultController extends BaseController{
    //Vamos a saber si se está haciendo un get, post , put o delete para poder hacer la acción correspondiente
    //private $requesMethod;
    private ResultModel $resultModel;

    public function __construct() {
        parent::__construct();
        $this->resultModel = new ResultModel();
    }

    public function index(){
        $this->view->param = $this->getAllResultsCaseFromDB();
        //var_dump($this->view->param);
        $this->view->render("results/index");    
    }

    // Mtehod cases
    private function getAllResultsCase() {
        //$this->getAllResultsFromArray();
        $this->getAllResultsCaseFromDB();
    }

    private function getAllResultsCaseFromDB(){
        try{
            $results = $this->resultModel->GetAll();
            if((gettype($results) === 'array') && is_array($results)){
                if(count($results) > 0){
                    return $results;
                }
            }
        }catch(Exception $e){
            $e->getMessage();

        }
        return null;        
    }
}