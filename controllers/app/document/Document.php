<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 7:48 PM
 */
use ArrayQuery\QueryBuilder;
class Document
{
    public $document_types = array();
    public function __construct()
    {
        $document_types[] = (new InvoiceType())->get_meta();
    }


    function document_type_option_name($document_type,$type_option){
        $result = "";
        $array_instance = new ArrayAction();
        $document_type_info = $this->document_types($document_type);
        if ($document_type_info){
            $options = $document_type_info['options'];
            $keys = array(
                "label"=> $type_option
            );
            $option_info = $array_instance->filter_in_array($options,$keys,false);
            if ($option_info){
                $result = $option_info['name'];
            }
        }
        return $result;
    }
    function document_type_name($document_type){
        $result = "";
        $document_type_info = $this->document_types($document_type);
        if ($document_type_info){
            $name = $document_type_info['name'];
            $result = $name;
        }
        return $result;
    }
}