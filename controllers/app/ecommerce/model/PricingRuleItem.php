<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\CourierPricingRuleItem\Model;

trait CourierPricingRuleItemTrait{
    public $id = "";
    public $rule_id = "";
    public $unit = "";
    public $rate = "";
    public $time = "";
    public $active = "";
}

class CourierPricingRuleItem{
    use CourierPricingRuleItemTrait;
}
class CourierPricingRuleItemSchema implements \ModelInterface
{
    use CourierPricingRuleItemTrait;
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

class CourierPricingRuleItemView extends CourierPricingRuleItem {
    public function __construct()
    {
       $this->id = "courier_pricing_rule_items.id";
       $this->rule_id = "courier_pricing_rule_items.rule_id";
       $this->unit = "courier_pricing_rule_items.unit";
       $this->rate = "courier_pricing_rule_items.rate";
       $this->time = "courier_pricing_rule_items.time";
       $this->active = "courier_pricing_rule_items.active";

    }
}

class CourierPricingRuleItemListView extends CourierPricingRuleItem {
    public function __construct()
    {
        $this->id = "courier_pricing_rule_items.id";
        $this->rule_id = "courier_pricing_rule_items.rule_id";
        $this->unit = "courier_pricing_rule_items.unit";
        $this->rate = "courier_pricing_rule_items.rate";
        $this->time = "courier_pricing_rule_items.time";
        $this->active = "courier_pricing_rule_items.active";

    }
}

