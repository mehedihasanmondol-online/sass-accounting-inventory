<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 2:29 PM
 */

namespace App\ApplicationUser\Model;

trait ApplicationUserTrait{
    public $id = "";
    public $document_id = "";
    public $user_id = "";
}


class ApplicationUser
{
    use ApplicationUserTrait;
}

class ApplicationUserSchema implements \ModelInterface {
    use ApplicationUserTrait;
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
class ApplicationUserView extends ApplicationUser {
    public function __construct()
    {
        $this->document_id = "application_users.document_id";
        $this->user_id = "application_users.user_id";
    }
}

class ApplicationUserDocumentView extends ApplicationUser {
    public $designation = "admin_designation_tag.tag as designation";
    public $name = "
    
    case when application_users.user_id = 'all' then 'All teacher' else profiles.name end as name
    ";
    public function __construct()
    {
        $this->document_id = "application_users.document_id";
        $this->user_id = "application_users.user_id";

    }
}

class ApplicationUserExistView extends ApplicationUser {
    public $name = "profiles.name";
    public $mobile = "profiles.mobile";
    public $start_date = "applications.start_date";
    public $end_date = "applications.end_date";
    public $document_type_option_id = "documents.type_option as document_type_option_id";

}



