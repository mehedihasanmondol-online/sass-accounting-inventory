<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/10/2021
 * Time: 1:59 PM
 */

namespace App\CheckDocument\Model;

trait CheckDocumentTrait{
    public $id = "";
    public $document_id = "";
    public $user_id = "";
    public $status = "";
}


class CheckDocument
{
    use CheckDocumentTrait;
}

class CheckDocumentSchema implements \ModelInterface {
    use CheckDocumentTrait;
    public function get_schema(){
        /// to be continue when available time

//        $this->type = new \ModelFieldDesigner("type","30","varchar","index","");
//        $this->type_option = new \ModelFieldDesigner("type","30","varchar","index","");
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class CheckDocumentView extends CheckDocument {
    public function __construct()
    {
        $this->user_id = "checked_documents.user_id";
        $this->status = "checked_documents.status";
    }
}
