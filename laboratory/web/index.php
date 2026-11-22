<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'vendor/autoload.php';
require 'env.php';
/*
require_once __DIR__ . '/src/controllers/NoteController.php';
require_once __DIR__ . '/src/controllers/actController.php';
require_once __DIR__ . '/src/utils/responseMethod.php';
*/

use Tipolisto\Lab\controllers\UserController;
use Tipolisto\Lab\controllers\LaboratoryController;
use Tipolisto\Lab\controllers\InvoicingController;
use Tipolisto\Lab\controllers\TestController;
use Tipolisto\Lab\controllers\ResultController;
use Tipolisto\Lab\controllers\NoteController;
use Tipolisto\Lab\controllers\ActController;
use Tipolisto\Lab\controllers\AuthController;





$authController = new AuthController();


if(isset($_POST['submit']) && $_POST['submit'] == "login"){
    
    $authController->login();
 
}else{





    $url = isset($_GET['url']) ? $_GET['url']:"home";
    //Se borra cualquier diagonal que se encuentra al final de la url
    $url = rtrim($url,'/');
    $url=explode('/', $url);
    $url0=strtolower($url[0]);
    //var_dump($url);



    if(empty($url)){
        //ResponseMethod::printError(500,'TL say: Page not found');
        require_once __DIR__ .'/src/views/home.php';
    }else if($url0=="notes"){
        if(count($url)>1){
            $requesMethod = $_SERVER['REQUEST_METHOD'];
            switch ($requesMethod) {
                case 'GET':
                    $id=isset($url[1]) ? $url[1] : "noId";
                    $controller = new NoteController();
                    $controller->show($id);
                    break;
                default:
                    break;
            }
           
        }else{
            //echo "la ruta son ".count($url)." elementos";
            $controller = new NoteController();
            $controller->index();
        }
    //http://lab.es/index
    //https://lab.tipolisto.es/users
    }else if($url0=="users"){
        $controller =new UserController();
        $controller->index();
    //http://lab.es/laboratories
    //https://lab.tipolisto.es/laboratories
    }else if($url0=="laboratories"){
         if(count($url)>1){
            $requesMethod = $_SERVER['REQUEST_METHOD'];
            switch ($requesMethod) {
                case 'GET':
                    $id=isset($url[1]) ? $url[1] : "noId";
                    $controller = new LaboratoryController();
                    $controller->show($id);
                    break;
                default:
                    break;
            }
           
        }else{
            $controller = new LaboratoryController();
            $controller->index();
        }

    }else if($url0=="tests"){
        $controller = new TestController();
        $controller->index();
    //http://lab.es/results
    //https://lab.tipolisto.es/results
    }else if($url0=="results"){
        $controller = new ResultController();
        $controller->index();
    }//Actas
    //http://lab.es/acts
    //https://lab.tipolisto.es/acts
    else if($url0=="acts"){
        //$controller = ActController::getInstance();
        $controller = new ActController();
        $controller->index();
    // Facturas
    }else if($url0=="invoicings"){
        $controller = new InvoicingController();
        $controller->index();
    }else if($url0=="auth"){
        $method=isset($url[1]) ? $url[1] : "noMethod";
        if($method=="login"){
            $authController->login();
        }else if($method=="logout"){
            $authController->logout();
        }else if($method=="recoveryPassword"){
            //$authController->recoveryPassword();
        }else{
            //$authController->loginForm("Method not found ".$method);
        }
    }else if($url0=="home" || $url0=="index" || $url0=="inicio" || $url0=="inicio.php" || $url0=="index.php"){
        if(!isset($_SESSION['user'])){
            //include_once __DIR__ .'/src/views/auth/login.php';
            $authController->loginForm();
        }else{
            if(isset($_SESSION['user']) && $_SESSION['user'] == "admin"){
                $authController->show_admin_menu();
            }else {
                $authController->show_user_menu();
            }
            //include_once __DIR__ .'/src/views/users/menu.php';
        }
        //require_once __DIR__ .'/src/views/home.php';
    }else if($url0=="schema"){
        require_once __DIR__ .'/src/views/schema.php';
    }else if($url0=="about"){
        require_once __DIR__ .'/src/views/about.php';
    }else if($url0=="contact"){
        require_once __DIR__ .'/src/views/contact.php';
    }else if($url0=="whatis"){
        require_once __DIR__ .'/src/views/whatis.php';
    }else{
        require_once __DIR__ .'/src/views/home.php';
    }



}



