<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 2:45 PM
 */

namespace App\OverTimePayOffRule\Model;

trait OverTimePayOffRuleTrait{
    public $id = "";
    public $item_id = "";
    public $unit_id = "";
    public $bonus_category = "";
    public $bonus_type = "";
    public $sale_quantity = "";
    public $amount = "";
    public $active = "";
    public $time = "";
}

class OverTimePayOffRule
{
    use OverTimePayOffRuleTrait;
}
class OverTimePayOffRuleSchema implements \ModelInterface{
    use OverTimePayOffRuleTrait;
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

class OverTimePayOffRuleView {
    use OverTimePayOffRuleTrait;
    public function __construct()
    {
        $this->item_id = "pay_structure_over_time_pay_off_rules.item_id";
        $this->id = "pay_structure_over_time_pay_off_rules.id";
        $this->unit_id = "pay_structure_over_time_pay_off_rules.unit_id";
        $this->bonus_category = "pay_structure_over_time_pay_off_rules.bonus_category";
        $this->bonus_type = "pay_structure_over_time_pay_off_rules.bonus_type";
        $this->sale_quantity = "pay_structure_over_time_pay_off_rules.sale_quantity";
        $this->amount = "pay_structure_over_time_pay_off_rules.amount";
        $this->active = "pay_structure_over_time_pay_off_rules.active";


    }
}
