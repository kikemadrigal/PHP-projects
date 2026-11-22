<?php
require_once __DIR__ . '/../models/userModel.php';
require_once __DIR__ . '/../utils/responseMethod.php';
class UserController {
    //Vamos a saber si se está haciendo un get, post , put o delete para poder hacer la acción correspondiente
    private $requesMethod;
    private UserModel $userModel;
    private static $instance = null;
    public static function getInstance(){
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->userModel = new UserModel();
    }
    public function getAllUsersCase() {
        $this->getAllUsersCaseFromDB();
    }

    private function getAllUsersCaseFromDB(){
        try{
            $users = $this->userModel->getAll("users");
            if((gettype($users) === 'array') && is_array($users)){
                if(count($users) > 0){
                    ResponseMethod::printJSON("SUCCESS",$users);
                }else{
                    ResponseMethod::printJSON('users not found');
                }
            }
        }catch(Exception $e){
            //print json_encode(['message' => 'Error: ' . $e->getMessage()]);
           ResponseMethod::printError(500,'Error al obtener los albaranes: ' . $e->getMessage());
        }
    }

}