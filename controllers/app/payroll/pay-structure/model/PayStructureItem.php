<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

namespace App\PayStructureItem\Model;

trait PayStructureItemTrait
{
    public $id = "";
    public $template_id = "";
    public $calculation_type = "";
    public $amount = "";
    public $service_title = "";
    public $cost_type = "";

}


class PayStructureItem
{
    use PayStructureItemTrait;
}

class PayStructureItemSchema implements \ModelInterface{
    use PayStructureItemTrait;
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

class PayStructureItemView {
    use PayStructureItemTrait;
    public function __construct()
    {
        $this->service_title = "pay_structure_template_items.service_title";
        $this->cost_type = "pay_structure_template_items.cost_type";
        $this->calculation_type = "pay_structure_template_items.calculation_type";
        $this->amount = "pay_structure_template_items.amount";

    }
}


