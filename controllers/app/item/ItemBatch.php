<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class ItemBatch
{
    public $model;
    public $assistant;

    use \App\ItemBatch\Model\ItemBatchTrait;


    public function __construct($connection = null)
    {

        $this->model = new App\ItemBatch\Model\ItemBatch();
        $this->assistant = new CommonAssistant($connection);
    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\ItemBatch\Model\ItemBatchView());
        $sql = "
        where item_batches.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("item_batches",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function create(){
        $create = $this->assistant->crud->creator("item_batches",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $create;
    }

    public function get_next_batch($document_type_id,$document_type_option_id){
        $document_instance = new Document($this->assistant->crud->connection);
        $document_type_info = $document_instance->document_type_option_info($document_type_id,$document_type_option_id);
        $prefix = "";
        if ($document_type_info){
            $name = $document_type_info->type_name;
            $name .= " ".$document_type_info->type_option_name;
            $prefix = (new StringAction())->short_form_of_sentence($name);
        }

        $last_update_instance = new LastUpdate($this->assistant->crud->connection);

        $last_update_instance->update_properties($document_type_id."-".$document_type_option_id,"batch_id","","");

        $next_amount = intval($last_update_instance->value) + 1;
        $last_update_instance->value = $next_amount;

        $this->batch = $prefix ."".$next_amount;

        $last_update_instance->assign();
        $this->time = $this->assistant->time->current_time_stamp();
        $this->create();

        return $this->id;
    }

    public function get_multiple_item_batches($batch_ids){
        if (gettype($batch_ids) != 'array'){
            $item_ids = explode(",",$batch_ids);
        }
        $join_ids = $this->assistant->crud->sql_in_maker($batch_ids);
        $columns = $this->assistant->crud->columns_by_model(new \App\ItemBatch\Model\ItemBatchView());
        $sql = "
        where item_batches.id in($join_ids) ";
        $data = array(
        );
        if (!$batch_ids){
            return array();
        }
        return $this->assistant->crud->retriever("item_batches",$columns,$sql,$data,true);
    }





}