<?php
require_once __DIR__ . '/../models/invoicingModel.php';
require_once __DIR__ . '/../utils/responseMethod.php';

class InvoicingController {
    //Vamos a saber si se está haciendo un get, post , put o delete para poder hacer la acción correspondiente
    private $requesMethod;
    private InvoicingModel $invoicingModel;
    private static $instance = null;
    public static function getInstance(){
        if(self::$instance === null){
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->invoicingModel = new InvoicingModel();
    }

    public function handleRequest() {
        $this->requesMethod = $_SERVER['REQUEST_METHOD'];
        switch ($this->requesMethod) {
            case 'GET':
                $this->getAllInvoicingsCase();
                break;
            default:
                ResponseMethod::printError(400);
                break;
        }
    }

    // Mtehod cases
    public function getAllInvoicingsCase() {
        $this->getAllInvoicingsCaseFromDB();
    }

    // Private methods
    private function getAllInvoicingsCaseFromDB(){
        try{
            $invoicings = $this->invoicingModel->getAll("invoicing");
            if((gettype($invoicings) === 'array') && is_array($invoicings)){
                if(count($invoicings) > 0){
                    ResponseMethod::printJSON("SUCCESS",$invoicings);
                }else{
                    ResponseMethod::printJSON('Invoicings not found');
                }
            }
        }catch(Exception $e){
            print json_encode(['message' => 'Error: ' . $e->getMessage()]);
           //ResponseMethod::printError(500,'Error al obtener los albaranes: ' . $e->getMessage());
        }
    }

}