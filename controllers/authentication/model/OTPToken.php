<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/2/2021
 * Time: 9:54 AM
 */

namespace Record\OTPToken\Model;


trait OTPTokenTrait{
    public $id = "";
    public $category = "";
    public $token = "";
    public $time = "";
    public $expire = "";
    public $user = "";
    public $active = "";


}
class OTPToken{
    use OTPTokenTrait;
}
class OTPTokenSchema
{
    use OTPTokenTrait;


    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class OTPTokenView extends OTPToken {
    public function __construct()
    {
        $this->category = "otp_tokens.category";
        $this->expire = "otp_tokens.expire";
        $this->time = "otp_tokens.time";
        $this->id = "otp_tokens.id";
        $this->token = "otp_tokens.token";
        $this->user = "otp_tokens.user";

    }
}
