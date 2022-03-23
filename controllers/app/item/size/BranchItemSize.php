<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 1:26 PM
 */

class BranchItemSize
{
    public $model;
    public $assistant;

    use \App\BranchItemSize\Model\BranchItemSizeTrait;

    public $assigned = false;
    public $increment_string = '';

    public $document_id = '';

    public $quantity = 0;
    public $flat_quantity = 0;
    public $flat_rate = 0;
    public $unit_id = 0;
    public $rate = 0;
    public $purchase_price = 0;
    public $item_name = "";
    public $size_name = "";

    public $document_type_id = 6;
    public $document_type_option_id = 17;

    public function __construct($connection = null)
    {
        $this->model = new App\BranchItemSize\Model\BranchItemSize();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($item_id,$branch_id,$size_id){
        $columns = $this->assistant->crud->columns_by_model(new App\BranchItemSize\Model\BranchItemSizeView());
        $sql = "left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        where branch_item_sizes.item_id = :item_id and branch_item_sizes.branch_id = :branch_id and branch_item_sizes.item_size_id = :size_id";
        $data = array(
            ":item_id" => $item_id,
            ":size_id" => $size_id,
            ":branch_id" => $branch_id
        );
        $result = $this->assistant->crud->retriever("branch_item_sizes",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        return true;

    }

    public function get_branch_item_sizes($item_id,$branch_id){
        $columns = $this->assistant->crud->columns_by_model(new App\BranchItemSize\Model\BranchItemSizeView());
        $sql = "left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        where branch_item_sizes.item_id = :item_id and branch_item_sizes.active = :active and branch_item_sizes.branch_id = :branch_id";
        $data = array(
            ":active" => 1,
            ":item_id" => $item_id,
            ":branch_id" => $branch_id,
        );
        $result = $this->assistant->crud->retriever("branch_item_sizes",$columns,$sql,$data,true);

        return $result;
    }

    public function get_branch_item_size_details($branch_item_size_ids){
        $join_ids = $this->assistant->crud->sql_in_maker($branch_item_size_ids);
        $columns = $this->assistant->crud->columns_by_model(new App\BranchItemSize\Model\BranchItemSizeView());
        $sql = "left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        where branch_item_sizes.branch_item_size_id in($join_ids)";
        $data = array(
        );
        $result = $this->assistant->crud->retriever("branch_item_sizes",$columns,$sql,$data,true);

        return $result;
    }
    
    public function get_multiple_branch_item_sizes($branch_item_ids){
        if (gettype($branch_item_ids) != 'array'){
            $branch_item_ids = explode(",",$branch_item_ids);
        }
        $join_ids = $this->assistant->crud->sql_in_maker($branch_item_ids);
        $columns = $this->assistant->crud->columns_by_model(new App\BranchItemSize\Model\BranchItemSizeBranchItemView());
        $sql = "left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id  
        where branch_item_sizes.branch_item_id in($join_ids) and branch_item_sizes.active = :active ";
        $data = array(
            ":active" => 1,
        );
        if (!$branch_item_ids){
            return array();
        }
        return $this->assistant->crud->retriever("branch_item_sizes",$columns,$sql,$data,true);
    }


    public function update_stock($branch_item_size_id,$stock){
        $this->assistant->crud->modifier("branch_item_sizes","where branch_item_size_id = :branch_item_size_id",array(
            "updates" => array(
                "stock" => $stock
            ),
            "condition_data" => array(
                ":branch_item_size_id" => $branch_item_size_id
            )
        ));
        return true;
    }
    


    public function create(){
        return $this->assistant->crud->creator("branch_item_sizes",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function deactivate_all($item_id){
        $sql = "where item_id = :item_id ";
        return $this->assistant->crud->modifier("branch_item_sizes",$sql,array(
            'updates' => array(
                "active" => 0
            ),
            "condition_data" => array(
                ":item_id" => $item_id,
            )
        ));
    }



    public function assign($item_id,$branch_id){
        $array_instance = new ArrayAction();
        $item_sizes = (new ItemSize($this->assistant->crud->connection))->get_item_sizes($item_id);
        $before_branch_item_sizes = $this->get_branch_item_sizes($item_id,$branch_id);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $branch_item_instance->update_properties($item_id,$branch_id);
        $new_size_ids = array();


        foreach ($item_sizes as $item_size){
            if (!$array_instance->filter_in_array($before_branch_item_sizes,array(
                "item_size_id" => $item_size['id'],
                "branch_id" => $branch_id,
            ))){
                $new_size_ids[] = $item_size['id'];
            }
        }

        $id_maker_instance = new IdMaker($this->assistant->crud->connection);
        $time = $this->assistant->time->current_time_stamp();
        foreach ($new_size_ids as $id){
            $id_maker_instance->create("branch_item_size",$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_device(),$branch_item_instance->branch_item_id);
            $this->branch_item_size_id = $id_maker_instance->generated_id;
            $this->item_size_id = $id;
            $this->item_id = $item_id;
            $this->stock = 0;
            $this->active = 1;
            $this->time = $time;
            $this->branch_id = $branch_id;
            $this->branch_item_id = $branch_item_instance->branch_item_id;
            $this->create();
        }

        return true;
    }


}