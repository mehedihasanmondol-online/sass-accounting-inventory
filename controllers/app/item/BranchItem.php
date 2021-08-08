<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 1:26 PM
 */

class BranchItem
{
    public $model;
    public $assistant;

    use \App\BranchItem\Model\BranchItemTrait;

    public $assigned = false;
    public $increment_string = '';

    public function __construct($connection = null)
    {
        $this->model = new App\BranchItem\Model\BranchItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($item_id,$branch_id){
        $columns = $this->assistant->crud->columns_by_model(new App\BranchItem\Model\BranchItemView());
        $sql = "where item_id = :item_id and branch_id = :branch_id ";
        $data = array(
            ":item_id" => $item_id,
            ":branch_id" => $branch_id
        );
        $result = $this->assistant->crud->retriever("branch_items",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{

            $this->assigned = 0;
            $this->item_id = $item_id;
            $this->branch_id = $branch_id;
            $this->stock = 0;
            $this->average_rate = 0;
            $this->active = 1;
            $this->time = $this->assistant->time->current_time_stamp();
        }
        return true;

    }

    public function get_branch_item(){
        return $this->assistant->crud->object_vars_by_model(new App\BranchItem\Model\BranchItemPropertyView(),$this);
    }
    public function update_stock($branch_item_id,$stock){
        $this->assistant->crud->modifier("branch_items","where branch_item_id = :branch_item_id",array(
            "updates" => array(
                "stock" => $stock
            ),
            "condition_data" => array(
                ":branch_item_id" => $branch_item_id
            )
        ));
        return true;
    }
    
    public function get_stocks($branch_item_ids){
        $join_ids = $this->assistant->crud->sql_in_maker($branch_item_ids);
        $columns = $this->assistant->crud->columns_by_model(new App\BranchItem\Model\BranchItemStockView());
        $sql = "left join items on items.item_id = branch_items.item_id 
        left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id 
        where branch_items.branch_item_id in($join_ids) ";
        $data = array();
        return $this->assistant->crud->retriever("branch_items",$columns,$sql,$data,true);

    }
    public function estimate_branch_items($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $search_keyword = $requirement['search_keyword'] ?? '';
        $search_keyword = trim($search_keyword);
        $branch_item_ids = $requirement['branch_item_ids'] ?? '';
        if (gettype($branch_item_ids) != 'array'){
            $branch_item_ids = explode(",",$branch_item_ids);
        }
        $branch_item_ids = $array_instance->remove_empty_elements($branch_item_ids);

        $sql = " left join items on items.item_id = branch_items.item_id  
        left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id  
        left join tags as group_tag on group_tag.id = items.group_id 
        left join tags as category_tag on category_tag.id = items.group_id 
         where items.active = :active and branch_items.active = :assign and 
        (
        items.name like :name_keyword or 
        items.code like :code_keyword or 
        items.barcode like :barcode_keyword or
        brand_tag.tag like :brand_keyword or 
        group_tag.tag like :group_keyword or 
        category_tag.tag like :category_keyword 
        ) and branch_items.branch_id = :branch_id 
        ";


        $sql_data = array(
            ":active" => 1,
            ":assign" => 1,
            ":branch_id" => $this->assistant->client->logged_branch_id(),
            ":name_keyword" => "%".$search_keyword."%",
            ":code_keyword" => "%".$search_keyword."%",
            ":barcode_keyword" => "%".$search_keyword."%",
            ":brand_keyword" => "%".$search_keyword."%",
            ":group_keyword" => "%".$search_keyword."%",
            ":category_keyword" => "%".$search_keyword."%",
        );

        if ($branch_item_ids){
            $join_branch_item_ids = $this->assistant->crud->sql_in_maker($branch_item_ids);
            $sql .= " and branch_items.branch_item_id in($join_branch_item_ids) ";
        }

        $sql .= " limit $skip,$limit ";

        $columns = $this->assistant->crud->columns_by_model(new App\BranchItem\Model\BranchItemSelectizeView());
        $debugger->data = $this->assistant->crud->retriever("branch_items",$columns,$sql,$sql_data,true);
        $debugger->status = 1;
        $debugger->add_property("limit", $limit);

        return $debugger;
    }

    public function add(){
        $id_maker_instance = new IdMaker($this->assistant->crud->connection);
        $id_maker_instance->create("branch_item",$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_device(),$this->item_id);
        $this->branch_item_id = $id_maker_instance->generated_id;
        $this->stock = 0;
        $this->active = 1;
        $this->time = $this->assistant->time->current_time_stamp();
        $this->average_rate = 0;
        return $this->assistant->crud->creator("branch_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }
    public function update_average_rate($average_rate,$item_id,$branch_id){
        $sql = "where item_id = :item_id and branch_id = :branch_id";
        return $this->assistant->crud->modifier("branch_items",$sql,array(
            'updates' => array(
                "average_rate" => $average_rate
            ),
            "condition_data" => array(
                ":item_id" => $item_id,
                ":branch_id" => $branch_id,
            )
        ));
    }

    public function update_status($active,$item_id,$branch_id){
        $sql = "where item_id = :item_id and branch_id = :branch_id";
        return $this->assistant->crud->modifier("branch_items",$sql,array(
            'updates' => array(
                "active" => $active
            ),
            "condition_data" => array(
                ":item_id" => $item_id,
                ":branch_id" => $branch_id,
            )
        ));
    }

    public function deactivate_all($item_id){
        $sql = "where item_id = :item_id ";
        return $this->assistant->crud->modifier("branch_items",$sql,array(
            'updates' => array(
                "active" => 0
            ),
            "condition_data" => array(
                ":item_id" => $item_id,
            )
        ));
    }


    public function get_assigned($item_id){
        $columns = $this->assistant->crud->columns_by_model(new App\BranchItem\Model\BranchItemView());
        $sql = "where item_id = :item_id and active = :active ";
        $data = array(
            ":item_id" => $item_id,
            ":active" => 1,
        );
        return $this->assistant->crud->retriever("branch_items",$columns,$sql,$data,true);

    }

    public function assign(){
        if ($this->assigned){
            $result = true;
        }
        else{
            $id_maker_instance = new IdMaker($this->assistant->crud->connection);
            $id_maker_instance->create("branch_item",$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_device(),$this->item_id);
            $this->branch_item_id = $id_maker_instance->generated_id;
            $result = $this->add();
        }
        return $result;
    }

}