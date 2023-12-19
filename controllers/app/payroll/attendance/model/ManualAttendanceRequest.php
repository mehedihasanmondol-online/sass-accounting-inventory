<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 2:20 PM
 */

namespace App\ManualAttendanceRequest\Model;


trait ManualAttendanceRequestTrait{
    public $id = "";
    public $document_id = "";
    public $date = "";
    public $active = "";
    public $note = "";
    public $verifier = "";
    public $device_sn = "";
}

class ManualAttendanceRequest
{
    use ManualAttendanceRequestTrait;
}

class manual_attendance_requestschema implements \ModelInterface {
    use ManualAttendanceRequestTrait;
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


class ManualAttendanceRequestView extends ManualAttendanceRequest {
    public $branch_id = "documents.branch_id";
    public function __construct()
    {
        $this->document_id = "manual_attendance_requests.document_id";
        $this->date = "manual_attendance_requests.date";
        $this->note = "manual_attendance_requests.note";
        $this->active = "manual_attendance_requests.active";
        $this->verifier = "manual_attendance_requests.verifier";
        $this->device_sn = "manual_attendance_requests.device_sn";
    }
}

class ManualAttendanceRequestDocumentView extends ManualAttendanceRequestView {

    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $document_type = "documents.type as document_type";
    public $document_type_option = "documents.type_option document_type_option";
    public $creator_id = "documents.creator_id";
    public $authorization_status = "manual_attendance_requests.active as authorization_status";
    public $check_user_id = "checked_documents.user_id as check_user_id";
    public $branch_id = "documents.branch_id";

    public function __construct()
    {
        parent::__construct();
    }
}

class ManualAttendanceRequestDocumentCustomPropertyView{
    public $document_type_option_name = "";
    public $print_date = "";
    public $document_time = "";
    public $date_string = "";
    public $end_date = "";
    public $items = array();
    public $user_ids = array();
    public $user_names = "";
    public $support_images = "";
    public $support_image_available = 0;
    public $date_format_date = "";
    public $date_format_end_date = "";
    public $activities = array();

}

class ManualAttendanceRequestBasicView extends ManualAttendanceRequest {
    public $member_id = "documents.member_id";
    public $receiver_name = "branches.name as receiver_name";
    public $time = "documents.time";
    public $type_option = "documents.type_option";
    public $authorization_status = "manual_attendance_requests.active as authorization_status";
    public $check_status = "documents.check_status";

    public function __construct()
    {
        $this->document_id = "manual_attendance_requests.document_id";
        $this->active = "manual_attendance_requests.active";
    }
}

