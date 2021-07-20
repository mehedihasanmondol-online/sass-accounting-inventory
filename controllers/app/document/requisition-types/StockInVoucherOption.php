<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 11:59 PM
 */

class StockInVoucherOption implements DocumentMeta
{
    use DocumentMetaTrait;
    public function __construct()
    {
        $this->add_document_option("item",46);
        $this->add_document_option("stock item",47);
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