<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class ProductSectionBlock
{
    public $model;
    public $assistant;

    use \App\ProductSectionBlock\Model\ProductSectionBlockTrait;
    public function __construct($connection = null)
    {

        $this->model = new App\ProductSectionBlock\Model\ProductSectionBlock();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_product_section_blocks($product_section_id){
        $columns = $this->assistant->crud->columns_by_model(new App\ProductSectionBlock\Model\ProductSectionBlockListView());
        $sql = "left join branch_items on branch_items.item_id = product_section_blocks.description and branch_items.branch_id = product_section_blocks.additional 
        left join items on items.item_id = branch_items.item_id 
        left join branches on branches.branch_id = branch_items.branch_id 
        where product_section_blocks.section_id = :product_section_id and 
        product_section_blocks.active = :active order by product_section_blocks.priority asc";
        $data = array(
            ":product_section_id" => $product_section_id,
            ":active" => 1,
        );
        return $this->assistant->crud->retriever("product_section_blocks",$columns,$sql,$data,true);

    }

    public function delete_areas($product_section_block_id){
        return $this->assistant->crud->modifier("product_section_blocks","where product_section_block_id = :product_section_block_id",array(
            "updates" => array(
                "active" => 2
            ),
            "condition_data" => array(
                ":product_section_block_id" => $product_section_block_id
            )
        ));
    }


    public function create(){
        $save = $this->assistant->crud->creator("product_section_blocks",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return $save;
    }

}