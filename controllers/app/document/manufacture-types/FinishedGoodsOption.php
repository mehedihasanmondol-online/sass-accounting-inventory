<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:05 AM
 */

class FinishedGoodsOption implements DocumentMeta
{
    use DocumentMetaTrait;
    public function __construct()
    {
        $this->add_document_option("Raw materials",50);
        $this->add_document_option("Raw materials stock",51);
        $this->add_document_option("Finished goods",52);
        $this->add_document_option("Finished goods stock",53);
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