<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:40 PM
 */

class PurchaseReturnOption implements DocumentTypeMeta
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_document_option("item",30);
        $this->add_document_option("stock item",31);
        $this->add_document_option("Return fine",32);
        $this->add_document_option("collection",33,'secondary_account');
        $this->add_document_option("round amount",34);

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