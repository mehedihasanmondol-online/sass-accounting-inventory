<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class ItemWarrantySerial
{
    public $model;
    public $assistant;

    use \App\ItemWarrantySerial\Model\ItemWarrantySerialTrait;


    public function __construct($connection = null)
    {

        $this->model = new App\ItemWarrantySerial\Model\ItemWarrantySerial();
        $this->assistant = new CommonAssistant($connection);
    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\ItemWarrantySerial\Model\ItemWarrantySerialView());
        $sql = "
        where item_warranty_serials.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("item_warranty_serials",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }


    public function is_exist($warranty_serial){
        $sql = "
        where item_warranty_serials.warranty_serial = :warranty_serial";
        $data = array(
            ":warranty_serial" => $warranty_serial,
        );

        return $this->assistant->crud->retriever("item_warranty_serials",'id',$sql,$data);

    }
    public function get_serial_info($warranty_serial){
        $columns = $this->assistant->crud->columns_by_model(new App\ItemWarrantySerial\Model\ItemWarrantySerialView());

        $sql = "
        where item_warranty_serials.warranty_serial = :warranty_serial";
        $data = array(
            ":warranty_serial" => $warranty_serial,
        );

        return $this->assistant->crud->retriever("item_warranty_serials",$columns,$sql,$data);

    }




    public function create(){
        $create = $this->assistant->crud->creator("item_warranty_serials",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $create;
    }

    public function get_next_warranty_serial($warranty_serial,$warranty_day){
        if ($this->is_exist($warranty_serial)){
            throw new Exception($warranty_serial." serial exist");
        }

        $this->warranty_serial = $warranty_serial;
        $this->warranty_day = $warranty_day;
        $this->time = $this->assistant->time->current_time_stamp();
        $this->warranty_expire = $this->assistant->time->next_time($warranty_day,0,0,"Y-m-d",$this->time);
        $this->create();

        return $this->id;
    }

    public function get_multiple_item_warranty_serials($warranty_serial_ids){
        if (gettype($warranty_serial_ids) != 'array'){
            $warranty_serial_ids = explode(",",$warranty_serial_ids);
        }
        $join_ids = $this->assistant->crud->sql_in_maker($warranty_serial_ids);
        $columns = $this->assistant->crud->columns_by_model(new \App\ItemWarrantySerial\Model\ItemWarrantySerialView());
        $sql = "
        where item_warranty_serials.id in($join_ids) ";
        $data = array(
        );
        if (!$warranty_serial_ids){
            return array();
        }
        return $this->assistant->crud->retriever("item_warranty_serials",$columns,$sql,$data,true);
    }


    public function get_multiple_item_warranty_serials_by_tags($warranty_serial_tags){
        if (gettype($warranty_serial_tags) != 'array'){
            $warranty_serial_tags = explode(",",$warranty_serial_tags);
        }
        $join_ids = $this->assistant->crud->sql_in_maker($warranty_serial_tags);
        $columns = $this->assistant->crud->columns_by_model(new \App\ItemWarrantySerial\Model\ItemWarrantySerialView());
        $sql = "
        where item_warranty_serials.warranty_serial in($join_ids) ";
        $data = array(
        );
        if (!$warranty_serial_tags){
            return array();
        }
        return $this->assistant->crud->retriever("item_warranty_serials",$columns,$sql,$data,true);
    }

    public function delete_serial($id){
        return $this->assistant->crud->deleter("item_warranty_serials","where id = :id ",array(":id" => $id));
    }






}