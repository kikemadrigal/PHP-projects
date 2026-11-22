<?php
require_once __DIR__ . '/../models/testModel.php';
require_once __DIR__ . '/../utils/responseMethod.php';
class TestController {
    //Vamos a saber si se está haciendo un get, post , put o delete para poder hacer la acción correspondiente
    private $requesMethod;
    private testModel $testModel;
    private static $instance = null;
    public static function getInstance(){
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->testModel = new testModel();
    }
    public function getAllTestsCase() {
        $this->getAllTestsCaseFromDB();
    }

    private function getAllTestsCaseFromDB(){
        try{
            $tests = $this->testModel->getAll("tests");
            if((gettype($tests) === 'array') && is_array($tests)){
                if(count($tests) > 0){
                    ResponseMethod::printJSON("SUCCESS",$tests);
                }else{
                    ResponseMethod::printJSON('tests not found');
                }
            }
        }catch(Exception $e){
            //print json_encode(['message' => 'Error: ' . $e->getMessage()]);
           ResponseMethod::printError(500,'Error al obtener los albaranes: ' . $e->getMessage());
        }
    }

}