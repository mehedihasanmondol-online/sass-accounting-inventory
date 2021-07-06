<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 6:15 PM
 */

class CommonAssistant
{
    public $crud;
    public $debugger;

    function __construct()
    {
        $this->crud = new Crud();
        $this->debugger = new Debugger();
    }

}