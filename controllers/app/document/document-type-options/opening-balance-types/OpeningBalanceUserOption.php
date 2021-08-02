<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:27 AM
 */

class OpeningBalanceUserOption implements DocumentTypeMeta
{
    use DocumentElementMetaTrait;
    public function __construct()
    {
        $this->add_document_option("balance",60);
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