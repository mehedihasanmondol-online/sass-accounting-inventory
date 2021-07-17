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