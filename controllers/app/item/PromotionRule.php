<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 2:52 PM
 */

class PromotionRule
{
    public $model;
    public $assistant;

    use \App\PromotionRule\Model\PromotionRuleTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\PromotionRule\Model\PromotionRule();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_promotion_rules($item_id){
        $columns = $this->assistant->crud->columns_by_model(new App\PromotionRule\Model\PromotionRuleView());
        $sql = "where item_id = :item_id  ";
        $data = array(
            ":item_id" => $item_id,
        );
        return $this->assistant->crud->retriever("item_promotion_rules",$columns,$sql,$data,true);

    }
}