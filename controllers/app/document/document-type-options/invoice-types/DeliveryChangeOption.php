<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:10 PM
 */

class DeliveryChangeOption implements DocumentTypeMeta
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_document_option("change item",13);
        $this->add_document_option("change stock item",14);
        $this->add_document_option("change new item",15);
        $this->add_document_option("change stock new item",16);
        $this->add_document_option("payment",17,'secondary_account');
        $this->add_document_option("collection",18,'secondary_account');
        $this->add_document_option("customer round amount",19);
        $this->add_document_option("company round amount",20);
    }

    function set_document_meta($name, $id)
    {
        // TODO: Implement set_document_meta() method.
        $this->set_meta($name,$id);
    }
    function add_document_option($name, $id,$accounts_selection_type="accounts_head")
    {
        // TODO: Implement add_document_option() method.
        $this->add_element($name,$id,$accounts_selection_type);
    }
}