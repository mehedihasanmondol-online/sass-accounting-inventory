<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class CourierPricingRuleItem
{
    public $model;
    public $assistant;

    use \App\CourierPricingRuleItem\Model\CourierPricingRuleItemTrait;
    public function __construct($connection = null)
    {

        $this->model = new App\CourierPricingRuleItem\Model\CourierPricingRuleItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_pricing_rule_items($rule_id){
        $columns = $this->assistant->crud->columns_by_model(new App\CourierPricingRuleItem\Model\CourierPricingRuleItemView());
        $sql = "
        where courier_pricing_rule_items.rule_id = :rule_id and courier_pricing_rule_items.active != :delete  order by courier_pricing_rule_items.unit asc ";
        $data = array(
            ":rule_id" => $rule_id,
            ":delete" => 2,
        );
        $result = $this->assistant->crud->retriever("courier_pricing_rule_items",$columns,$sql,$data,true);

        return $result;
    }

    public function get_multiple_pricing_rule_items($rule_ids){
        $join_rule_ids = $this->assistant->crud->sql_in_maker($rule_ids);
        $columns = $this->assistant->crud->columns_by_model(new App\CourierPricingRuleItem\Model\CourierPricingRuleItemView());
        $sql = "
        where courier_pricing_rule_items.rule_id in($join_rule_ids) and courier_pricing_rule_items.active != :delete  order by courier_pricing_rule_items.unit asc ";
        $data = array(
            ":delete" => 2,
        );
        $result = $this->assistant->crud->retriever("courier_pricing_rule_items",$columns,$sql,$data,true);

        return $result;
    }


    public function delete_rule_items($rule_id){
        return $this->assistant->crud->modifier("courier_pricing_rule_items","where rule_id = :rule_id",array(
            "updates" => array(
                "active" => 2
            ),
            "condition_data" => array(
                ":rule_id" => $rule_id
            )
        ));
    }


    public function create(){
        $save = $this->assistant->crud->creator("courier_pricing_rule_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return $save;
    }

}