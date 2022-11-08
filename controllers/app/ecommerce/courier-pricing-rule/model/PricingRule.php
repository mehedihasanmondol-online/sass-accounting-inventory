<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\CourierPricingRule\Model;

trait CourierPricingRuleTrait{
    public $id = "";
    public $name = "";
    public $time = "";
    public $active = "";
}

class CourierPricingRule{
    use CourierPricingRuleTrait;
}
class CourierPricingRuleSchema implements \ModelInterface
{
    use CourierPricingRuleTrait;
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

class CourierPricingRuleView extends CourierPricingRule {
    public function __construct()
    {
       $this->id = "courier_pricing_rules.id";
       $this->name = "courier_pricing_rules.name";
       $this->time = "courier_pricing_rules.time";
       $this->active = "courier_pricing_rules.active";

    }
}

class CourierPricingRuleListView extends CourierPricingRule {
    public function __construct()
    {
        $this->id = "courier_pricing_rules.id";
        $this->name = "courier_pricing_rules.name";
        $this->time = "courier_pricing_rules.time";
        $this->active = "courier_pricing_rules.active";

    }
}


class CourierPricingRulePropertyView extends CourierPricingRuleView {
    public $rule_items = true;


}

