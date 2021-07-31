<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/7/2021
 * Time: 7:48 PM
 */
use ArrayQuery\QueryBuilder;
class DocumentType
{

    public $document_types = array();
    public $document_type_options = array();
    public $document_elements = array();
    public function __construct()
    {
        $this->document_types[] = (new InvoiceType())->get_meta();
        $this->document_types[] = (new ReceiptType())->get_meta();
        $this->document_types[] = (new OpeningBalanceType())->get_meta();
        $this->document_types[] = (new ManufactureType())->get_meta();
        $this->document_types[] = (new RequisitionType())->get_meta();
        $this->document_types[] = (new BillType())->get_meta();
    }

    public function get_type_options(){
        foreach ($this->document_types as $document_type){
            foreach ($document_type['options'] as $type_option){
                $name = $document_type['name']." ".$type_option['name'];
                $this->document_type_options[] = (new DocumentTypeOptionMetaCreator($name,$type_option['id'],$document_type['id']))->get_meta();
            }
        }
        return $this->document_type_options;
    }

    public function get_document_elements(){
        foreach ($this->document_types as $document_type){
            foreach ($document_type['options'] as $type_option){
                $name = $document_type['name']." ".$type_option['name'];
                foreach ($type_option['options'] as $element){
                    $name = $document_type['name']." > ".$type_option['name']." > ".$element['name'];
                    $this->document_elements[] = (new DocumentElementMetaCreator($name,$element['id'],$type_option['id'],$document_type['id']))->get_meta();
                }

            }
        }
        return $this->document_elements;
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