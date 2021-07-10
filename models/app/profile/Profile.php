<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/9/2021
 * Time: 5:11 PM
 */

namespace App\Profile\Model;
class Profile implements \ModelInterface
{
    public $id = "";
    public $user_id = "";
    public $member_id = "";
    public $mobile = "";
    public $email = "";
    public $password = "";
    public $type = "";
    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}