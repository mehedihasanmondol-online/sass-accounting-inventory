<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 1/10/2022
 * Time: 12:29 PM
 */

class SystemNotificationTemplateParams
{
    public $company_name = "";
    public $user_name = "";
    public $user_type = "";
    public $mobile = "";
    public $password = "";
    public $total_amount = "";
    public $amount = "";
    public $due_amount = "";
    public $issue_date = "";
    public $status = "";
    public $document_preview_link = "";
    public $document_member_id = "";
    public $item_name = "";
    public $expire_date = "";
    public $batch = "";


    public function get_params(){
        return get_object_vars($this);
    }
}