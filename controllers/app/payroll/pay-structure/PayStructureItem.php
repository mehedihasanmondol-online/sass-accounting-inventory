<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class PayStructureItem
{
    public $model;
    public $assistant;

    use \App\PayStructureItem\Model\PayStructureItemTrait;
    public function __construct($connection = null)
    {

        $this->model = new App\PayStructureItem\Model\PayStructureItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_pay_structure_template_items_list($template_id){
        $columns = $this->assistant->crud->columns_by_model(new App\PayStructureItem\Model\PayStructureItemView());
        $sql = "
       
        where pay_structure_template_items.template_id = :template_id  ";
        $data = array(
            ":template_id" => $template_id,
        );
        $result = $this->assistant->crud->retriever("pay_structure_template_items",$columns,$sql,$data,true);

        return $result;
    }

    public function get_multiple_pay_structure_template_items($template_ids){
        if (gettype($template_ids) != 'array'){
            $template_ids = explode(",",$template_ids);
        }
        $join_ids = $this->assistant->crud->sql_in_maker($template_ids);
        $columns = $this->assistant->crud->columns_by_model(new App\PayStructureItem\Model\PayStructureItemPropertyView());
        $sql = "eft join items on items.item_id = pay_structure_template_items.item_id 
        where pay_structure_template_items.template_id in($join_ids) and items.active = :active ";
        $data = array(
            ":active" => 1,
        );
        if (!$template_ids){
            return array();
        }
        return $this->assistant->crud->retriever("pay_structure_template_items",$columns,$sql,$data,true);
    }


    public function delete_pay_structure_template_items($template_id){
        return $this->assistant->crud->deleter("pay_structure_template_items","where template_id = :template_id",array(
            ":template_id" => $template_id
        ));
    }


    public function create(){
        return $this->assistant->crud->creator("pay_structure_template_items",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }


}