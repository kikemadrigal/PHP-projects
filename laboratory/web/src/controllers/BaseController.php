<?php
namespace Tipolisto\Lab\controllers;
use Tipolisto\Lab\views\BaseView;
class BaseController {
    protected BaseView $view;
    function __construct(){
        $this->view=new BaseView();
    }
}