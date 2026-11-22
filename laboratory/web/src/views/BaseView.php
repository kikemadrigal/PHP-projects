<?php
namespace Tipolisto\Lab\views;
class BaseView{
    public  mixed $param;
    public  mixed $param2;
    function __construct(){}
    function render(string $name){
        require_once __DIR__ .'/../views/'.$name.'.php';
    }
}