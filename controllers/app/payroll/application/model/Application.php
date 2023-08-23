<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 2:20 PM
 */

namespace App\Application\Model;


trait ApplicationTrait{
    public $id = "";
    public $document_id = "";
    public $institute_id = "";
    public $start_date = "";
    public $end_date = "";
    public $message = "";
    public $application_tag = "";
    public $active = "";
    public $admin = "";
    public $note = "";
    public $type = "";
    public $verifier = "";
}

class Application
{
    use ApplicationTrait;
}

class ApplicationSchema implements \ModelInterface {
    use ApplicationTrait;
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


class ApplicationView extends Application {
    public function __construct()
    {
        $this->document_id = "applications.document_id";
        $this->institute_id = "applications.institute_id";
        $this->start_date = "applications.start_date";
        $this->end_date = "applications.end_date";
        $this->message = "applications.message";
        $this->application_tag = "applications.application_tag";
        $this->active = "applications.active";
        $this->admin = "applications.admin";
        $this->note = "applications.note";
        $this->type = "applications.type";
        $this->verifier = "applications.verifier";
    }
}

class ApplicationDocumentView extends ApplicationView {

    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $document_type = "documents.type as document_type";
    public $application_tag_name = "application_tag_info.tag as application_tag_name";
    public $document_type_option = "documents.type_option document_type_option";

    public $creator_id = "documents.creator_id";
    public $authorization_status = "applications.active as authorization_status";
    public $check_user_id = "checked_documents.user_id as check_user_id";
    public $admin_name = "admin.name as admin_name";

    public function __construct()
    {
        parent::__construct();
    }
}

class ApplicationDocumentCustomPropertyView{
    public $document_type_option_name = "";
    public $print_date = "";
    public $document_time = "";
    public $start_date = "";
    public $end_date = "";
    public $users = array();
    public $user_ids = array();
    public $user_names = "";
    public $support_images = "";
    public $support_image_available = 0;
    public $date_format_start_date = "";
    public $date_format_end_date = "";
    public $activities = array();

}

class ApplicationBasicView extends Application {
    public $member_id = "documents.member_id";
    public $receiver_name = "branches.name as receiver_name";
    public $time = "documents.time";
    public $type_option = "documents.type_option";
    public $authorization_status = "applications.active as authorization_status";
    public $check_status = "documents.check_status";
    public $day_difference = "DATEDIFF(applications.start_date, applications.end_date) AS day_difference";

    public $user_names = "(
    select GROUP_CONCAT(profiles.name) as names from application_users 
    left join profiles on profiles.user_id = application_users.user_id 
    where application_users.document_id = applications.document_id 
    ) as flag";
    public function __construct()
    {
        $this->document_id = "applications.document_id";
        $this->active = "applications.active";
        $this->type = "applications.type";
    }
}

class ApplicationInstituteBasicView extends Application {
    public $member_id = "documents.member_id";
    public $receiver_name = "profiles.name as receiver_name";
    public $flag = "application_tag.tag as flag";
    public $time = "documents.time";
    public $type_option = "documents.type_option";
    public $authorization_status = "applications.active as authorization_status";
    public $day_difference = "DATEDIFF(applications.start_date, applications.end_date) AS day_difference";
    public function __construct()
    {
        $this->document_id = "applications.document_id";
    }
}
