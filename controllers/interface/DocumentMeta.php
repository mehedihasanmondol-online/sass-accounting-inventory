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