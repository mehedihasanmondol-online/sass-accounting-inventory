<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:35 PM
 */

class PurchaseBillOption implements DocumentTypeMeta
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_document_option("transport cost",23);
        $this->add_document_option("discount",24);
        $this->add_document_option("vat",25);
        $this->add_document_option("item",26);
        $this->add_document_option("stock item",27);
        $this->add_document_option("Payment",28,'secondary_account');
        $this->add_document_option("round amount",29);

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