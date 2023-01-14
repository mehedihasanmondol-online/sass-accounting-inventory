<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/9/2021
 * Time: 5:11 PM
 */

namespace App\ReferrerPaymentMethod\Model;

trait ReferrerPaymentMethodTrait{
    public $id = "";
    public $user_id = "";
    public $account_number = "";
    public $account_name = "";
}

class ReferrerPaymentMethod{
    use ReferrerPaymentMethodTrait;
}
class ReferrerPaymentMethodSchema implements \ModelInterface
{
    use ReferrerPaymentMethodTrait;
    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class ReferrerPaymentMethodView extends ReferrerPaymentMethod{
    public function __construct()
    {
        $this->account_name = "referrer_payment_methods.account_name";
        $this->account_number = "referrer_payment_methods.account_number";
        $this->user_id = "referrer_payment_methods.user_id";
        $this->id = "referrer_payment_methods.id";

    }
}
