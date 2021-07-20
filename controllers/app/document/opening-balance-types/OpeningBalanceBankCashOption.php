<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:30 AM
 */

class OpeningBalanceBankCashOption
{
    use DocumentMetaTrait;
    public function __construct()
    {
        $this->add_document_option("balance",61);
    }

    function set_document_meta($name, $id)
    {
        // TODO: Implement set_document_meta() method.
        $this->set_meta($name,$id);
    }
    function add_document_option($name, $id,$options=array())
    {
        // TODO: Implement add_document_option() method.
        $this->add_option($name,$id,$options);
    }
}