<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/21/2021
 * Time: 12:02 AM
 */

class ManufactureType implements DocumentTypeMeta
{
    use DocumentTypeMetaTrait;
    public function __construct()
    {
        $this->set_document_meta("Manufacture",4);

        $this->add_document_option("Finished goods",14,( new FinishedGoodsOption())->options);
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