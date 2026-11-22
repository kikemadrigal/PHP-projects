<?php
namespace Tipolisto\Lab\controllers;

use Tipolisto\Lab\models\UserModel;
use Tipolisto\Lab\controllers\BaseController;
use Exception;


class UserController extends BaseController{
    //Vamos a saber si se está haciendo un get, post , put o delete para poder hacer la acción correspondiente
    //private $requesMethod;
    private UserModel $clientModel;

    public function __construct() {
        parent::__construct();
        $this->clientModel = new UserModel();
    }

    public function index(){
        $this->view->param = $this->getAllUsersCaseFromDB();
        //var_dump($this->view->param);
        $this->view->render("users/index");    
    }

    // Mtehod cases
    private function getAllUsersCase() {
        //$this->getAllUsersFromArray();
        $this->getAllUsersCaseFromDB();
    }

    private function getAllUsersCaseFromDB(){
        try{
            $users = $this->clientModel->getAll();
            if((gettype($users) === 'array') && is_array($users)){
                if(count($users) > 0){
                    return $users;
                }
            }
        }catch(Exception $e){
            $e->getMessage();

        }
        return null;        
    }
}