<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/5/2021
 * Time: 2:32 PM
 */

namespace App\UserLastPrice\Model;

trait UserLastPriceTrait{
    public $id = "";
    public $user_id = "";
    public $branch_item_id = "";
    public $price = "";
}
class UserLastPrice
{
    use UserLastPriceTrait;
}

class UserLastPriceSchema implements \ModelInterface {
    use UserLastPriceTrait;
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

class UserLastPriceView extends UserLastPrice {
    public function __construct()
    {
        $this->user_id = "user_last_prices.user_id";
        $this->branch_item_id = "user_last_prices.branch_item_id";
        $this->price = "user_last_prices.price";
    }
}



