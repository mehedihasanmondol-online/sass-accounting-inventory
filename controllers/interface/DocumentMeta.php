<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/31/2021
 * Time: 11:26 AM
 */

class DocumentMeta
{
    public $document_id = "";
    public $member_id = "";
    public function __construct($document_id,$member_id)
    {
        $this->document_id = $document_id;
        $this->member_id = $member_id;
    }
}

class DocumentTypeOptionInfoMeta
{
    public $type_name = "";
    public $type_label = "";
    public $type_option_name = "";
    public $type_option_label = "";
    public function __construct($type_name,$type_option_name,$type_label,$type_option_label)
    {
        $this->type_name = $type_name;
        $this->type_option_name = $type_option_name;
        $this->type_label = $type_label;
        $this->type_option_label = $type_option_label;
    }
}
