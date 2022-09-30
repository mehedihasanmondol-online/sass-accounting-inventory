<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 1:30 PM
 */

namespace System\DocumentNote\Model;

trait DocumentNoteTrait{
    public $id = "";
    public $document_id = "";
    public $issue_date = "";
    public $note = 0;
}
class DocumentNote{
    use DocumentNoteTrait;
}
class DocumentNoteSchema implements \ModelInterface
{
    use DocumentNoteTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}
class DocumentNoteView extends DocumentNote {
    public function __construct()
    {
        $this->document_id = "document_notes.document_id";
        $this->issue_date = "document_notes.issue_date";
        $this->note = "document_notes.note";
    }
}

class DocumentNoteReportView extends DocumentNote {
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $document_type = "documents.type";
    public $type_option = "documents.type_option";
    public function __construct()
    {
        $this->note = "document_notes.note";
        $this->document_id = "document_notes.document_id";
    }
}
