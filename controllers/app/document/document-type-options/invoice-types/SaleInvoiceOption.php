<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 2:53 PM
 */

class SaleInvoiceOption implements DocumentTypeMeta
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_document_option("transport cost",1);
        $this->add_document_option("discount",2);
        $this->add_document_option("vat",3);
        $this->add_document_option("item",4);
        $this->add_document_option("collection",5,'secondary_account');
        $this->add_document_option("round amount",6);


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