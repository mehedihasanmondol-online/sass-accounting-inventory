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

    function __construct($connection=null)
    {
        $this->crud = new Crud($connection);
        $this->debugger = new Debugger();
    }

}