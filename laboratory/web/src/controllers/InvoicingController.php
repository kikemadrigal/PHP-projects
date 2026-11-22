<?php
namespace Tipolisto\Lab\controllers;

use Tipolisto\Lab\models\InvoicingModel;
use Tipolisto\Lab\controllers\BaseController;
use Exception;
/*
require_once __DIR__ . '/../models/InvoicingModel.php';
require_once __DIR__ . '/../providers/InvoicingProvider.php';
require_once __DIR__ . '/../utils/responseMethod.php';
*/


class InvoicingController extends BaseController{
    //Vamos a saber si se está haciendo un get, post , put o delete para poder hacer la acción correspondiente
    //private $requesMethod;
    private InvoicingModel $invoicingModel;
    /*private static $instance = null;
    public static function getInstance(){
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }*/

    public function __construct() {
        parent::__construct();
        $this->invoicingModel = new InvoicingModel();
    }

    public function index(){
        $this->view->param = $this->getAllInvoicingsCaseFromDB();
        //var_dump($this->view->param);
        $this->view->render("invoicings/index");    
    }

    /*public function handleRequest() {
        $this->requesMethod = $_SERVER['REQUEST_METHOD'];
        switch ($this->requesMethod) {
            case 'GET':
                $this->getAllInvoicingsCase();
                break;
            default:
                //print json_encode(['message' => 'Método no permitido']);
                //http_response_code(405);
                ResponseMethod::printError(400);
                break;
        }
    }*/

    // Mtehod cases
    private function getAllInvoicingsCase() {
        //$this->getAllInvoicingsFromArray();
        $this->getAllInvoicingsCaseFromDB();
    }

    // Private methods
    /*private function getAllInvoicingsFromArray() {
        try{
            $invoicings = InvoicingProvider::GetAllDelliveryInvoicings();
            if((gettype($invoicings) === 'array') && is_array($invoicings)){
                if(count($invoicings) > 0){
                     ResponseMethod::printJSON("SUCCESS",$invoicings);
                }else{
                     ResponseMethod::printJSON('No se encontraron albaranes');
                }
            }
        }catch(Exception $e){
            ResponseMethod::printError(500,'Error al obtener los albaranes: ' . $e->getMessage());
        }
    }*/

    private function getAllInvoicingsCaseFromDB(){
        try{
            $invoicings = $this->invoicingModel->GetAll();
            if((gettype($invoicings) === 'array') && is_array($invoicings)){
                if(count($invoicings) > 0){
                    return $invoicings;
                }
            }
        }catch(Exception $e){
            $e->getMessage();

        }
        return null;        
    }

}