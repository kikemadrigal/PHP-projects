<?php
namespace Tipolisto\Lab\controllers;

use Tipolisto\Lab\models\LaboratoryModel;
use Tipolisto\Lab\controllers\BaseController;
use Exception;


class LaboratoryController extends BaseController{
    //Vamos a saber si se está haciendo un get, post , put o delete para poder hacer la acción correspondiente
    //private $requesMethod;
    private LaboratoryModel $clientModel;

    public function __construct() {
        parent::__construct();
        $this->clientModel = new LaboratoryModel();
    }

    public function index(){
        $this->view->param = $this->getAllLaboratoriesCaseFromDB();
        //var_dump($this->view->param);
        $this->view->render("laboratories/index");    
    }
    public function show(string $id){
        $this->view->param = $this->clientModel->getLaboratory("laboratories", intval($id));
        $this->view->render("laboratories/show");
    }

    // Mtehod cases
    private function getAllLaboratoriesCase() {
        //$this->getAllLaboratoriesFromArray();
        $this->getAllLaboratoriesCaseFromDB();
    }

    private function getAllLaboratoriesCaseFromDB(){
        try{
            $laboratories = $this->clientModel->GetAll();
            if((gettype($laboratories) === 'array') && is_array($laboratories)){
                if(count($laboratories) > 0){
                    return $laboratories;
                }
            }
        }catch(Exception $e){
            $e->getMessage();

        }
        return null;        
    }
}