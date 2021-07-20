<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:19 AM
 */

class ReceiptPaymentOption implements DocumentMeta
{
    use DocumentMetaTrait;
    public function __construct()
    {
        $this->add_document_option("item",56);
        $this->add_document_option("payment",57);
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