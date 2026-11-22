<?php
namespace Tipolisto\Lab\controllers;

use Tipolisto\Lab\models\TestModel;
use Tipolisto\Lab\controllers\BaseController;
use Exception;


class TestController extends BaseController{
    //Vamos a saber si se está haciendo un get, post , put o delete para poder hacer la acción correspondiente
    //private $requesMethod;
    private TestModel $testModel;

    public function __construct() {
        parent::__construct();
        $this->testModel = new TestModel();
    }

    public function index(){
        $this->view->param = $this->getAllTestsCaseFromDB();
        //var_dump($this->view->param);
        $this->view->render("tests/index");    
    }

    // Mtehod cases
    private function getAllTestsCase() {
        //$this->getAllTestsFromArray();
        $this->getAllTestsCaseFromDB();
    }

    private function getAllTestsCaseFromDB(){
        try{
            $tests = $this->testModel->GetAll();
            if((gettype($tests) === 'array') && is_array($tests)){
                if(count($tests) > 0){
                    return $tests;
                }
            }
        }catch(Exception $e){
            $e->getMessage();

        }
        return null;        
    }
}