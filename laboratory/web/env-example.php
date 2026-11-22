<?php
define('PRODUCTION',false);

if(PRODUCTION){
    define('PATHSERVER', 'https://tu-dominio.es/');

    define('SERVER','direccion-tu-servidor-mysql');
    define('USER','tu-usuario-base-datos');
    define('PASSWORD','contraseña-base-datos'); 
    define('DATABASE', 'nombre-base-datos'); 
}else{
    define('PATHSERVER', 'http://lab.es/');
    
    define('SERVER','localhost');
    define('USER','root');
    define('PASSWORD',''); 
    define('DATABASE', 'lab'); 
}


define('PATHCSS', PATHSERVER.'public/css/');
define('PATHJS', PATHSERVER.'public/js/');
define('PATHIMAGES', PATHSERVER.'public/images/');
define('PATHPDF', PATHSERVER.'public/pdf/');