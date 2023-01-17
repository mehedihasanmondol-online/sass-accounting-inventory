<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/12/2021
 * Time: 11:49 AM
 */

namespace App\Referrer\Model;

trait ReferrerTrait{
    public $id = "";
    public $user_id = "";
    public $second_contact = "";
    public $joining_date = "";
    public $address = "";
    public $active = "";
    public $nid = "";
    public $signature = "";
    public $login_schedule_switch = "";
    public $signature_switch = "";
    public $time = "";
    public $login_schedule = "";
    public $default_payment_method = "";
    public $commission = "";
    public $commission_expire_date = "";
}
class Referrer{
    use ReferrerTrait;
}
class ReferrerSchema implements \ModelInterface
{

    use ReferrerTrait;
    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class ReferrerView extends Referrer {
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $email = "profiles.email";
    public $type = "profiles.type";
    public $name = "profiles.name";
    public $image = "profiles.image";
    public $password = "profiles.password";

    public function __construct()
    {
        $this->user_id = "profiles.user_id";
        $this->second_contact = "referrers.second_contact";
        $this->joining_date = "referrers.joining_date";
        $this->address = "referrers.address";
        $this->active = "referrers.active";
        $this->nid = "referrers.nid";
        $this->signature = "referrers.signature";
        $this->login_schedule_switch = "referrers.login_schedule_switch";
        $this->signature_switch = "referrers.signature_switch";
        $this->signature_switch = "referrers.signature_switch";
        $this->time = "referrers.time";
        $this->login_schedule = "referrers.login_schedule";
        $this->default_payment_method = "referrers.default_payment_method";
        $this->commission = "referrers.commission";
        $this->commission_expire_date = "referrers.commission_expire_date";

    }
}

class ReferrerListView extends Referrer {
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";
    public $email = "profiles.email";
    public $name = "profiles.name";
    public $image = "profiles.image";

    public function __construct()
    {
        $this->user_id = "profiles.user_id";
    }
}

class ReferrerPropertyView extends ReferrerView {
    public $payment_methods = true;
    public $referral_link = true;
}


class ReferrerDocumentCheckView {
    public $check_user_name = "profiles.name as check_user_name";
    public $check_user_signature = "referrers.signature as check_user_signature";
    public $check_user_signature_switch = "referrers.signature_switch as check_user_signature_switch";

}
class ReferrerBalanceView {
    public $balance = "balance_update.accural_balance as balance";

}

class ReferrerDocumentCreatorView {
    public $creator_user_name = "profiles.name as creator_user_name";
    public $creator_user_mobile = "profiles.mobile as creator_user_mobile";
    public $creator_user_signature = "referrers.signature as creator_user_signature";
    public $creator_user_signature_switch = "referrers.signature_switch as creator_user_signature_switch";

}

class ReferrerSelectView extends Referrer {

    public $name = "profiles.name";
    public $member_id = "profiles.member_id";
    public $mobile = "profiles.mobile";

    public function __construct()
    {
        $this->user_id = "profiles.user_id";

    }
}


class ReferrerDocumentView {
    public $receiver_company_name = "profiles.name as receiver_company_name";
    public $receiver_contact_person = "referrers.second_contact as receiver_contact_person";
    public $receiver_mobile_number = "profiles.mobile as receiver_mobile_number";
    public $receiver_address = "referrers.address as receiver_address";

}