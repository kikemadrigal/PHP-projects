<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

/*require_once __DIR__ . '/src/controllers/NoteController.php';
require_once __DIR__ . '/src/controllers/actController.php';
require_once __DIR__ . '/src/utils/responseMethod.php';*/

require_once 'env.php';
require_once 'src/database/myPDO.php';
require_once 'src/controllers/userController.php';
require_once 'src/controllers/laboratoryController.php';
require_once 'src/controllers/testController.php';
require_once 'src/controllers/resultController.php';
require_once 'src/controllers/noteController.php';
require_once 'src/controllers/actController.php';
require_once 'src/controllers/invoicingController.php';
require_once 'src/utils/responseMethod.php';


$url = isset($_GET['url']) ? $_GET['url']:"note";
//Se borra cualquier diagonal que se encuentra al final de la url
$url = rtrim($url,'/');
$url=explode('/', $url);

$url=strtolower($url[0]);
//var_dump($url);
//http://apilab.es/cocacolo
if(empty($url)){
    //ResponseMethod::printError(500,'TL say: Page not found');
    print_menu();
//Los usuarios son: luis, Marta, jorge, etc
//http://apilab.es/users
//https://apilab.tipolisto.es/users
}else if($url=="users"){
    $controller = UserController::getInstance();
    $controller->getAllUsersCase();
}else if($url=="laboratories"){
    $controller = LaboratoryController::getInstance();
    $controller->getAllLaboratoriesCase();
//muestra
//http://apilab.es/notes
//https://apilab.tipolisto.es/notes
}else if($url=="notes"){
    $controller = NoteController::getInstance();
    $controller->getAllNotesCase();
//Actas
//http://apilab.es/tests
//https://apilab.tipolisto.es/tests
}else if($url=="tests"){
    $controller = TestController::getInstance();
    $controller->getAllTestsCase();
//http://apilab.es/results
//https://apilab.tipolisto.es/results
}else if($url=="results"){
    $controller = ResultController::getInstance();
    $controller->getAllResultsCase();
//Albaranes
//http://apilab.es/acts
//https://apilab.tipolisto.es/acts
}else if($url=="acts"){
    $controller = ActController::getInstance();
    $controller->getAllActsCase();
// Facturas
}else if($url=="invoicing"){
    $controller = InvoicingController::getInstance();
    $controller->getAllInvoicingsCase();
}else{
    //ResponseMethod::printError(500,'TL say: la web -'.$url.'- no existe, tocate la picha...');
    print_menu();
}


function print_menu(){
    echo '<ul>';
    echo '<li><a href="users">Users</a></li>';
    echo '<li><a href="laboratories">Laboratories</a></li>';
    echo '<li><a href="notes"> Notes</a></li>';
    echo '<li><a href="tests">Tests</a></li>';
    echo '<li><a href="results">Results</a></li>';
    echo '<li><a href="acts">Acts</a></li>';
    echo '<li><a href="invoicing">Invoicing</a></li>';
    echo '</ul>';
}



//localhost/lab/api/index.php
