<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 9:39 AM
 */

class LCShipmentItem
{
    public $model;
    public $assistant;

    use \App\LCShipmentItem\Model\LCShipmentItemTrait;
    public function __construct($connection = null)
    {
        $this->model = new App\LCShipmentItem\Model\LCShipmentItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("lc_shipment_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_lc_shipment_items($lCShipment_row_id){
        $columns = $this->assistant->crud->columns_by_model(new App\LCShipmentItem\Model\LCShipmentItemView());
        $sql = " 
        left join branch_items on branch_items.branch_item_id = lc_shipment_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        where lc_shipment_items.shipment_id = :shipment_id";
        $data = array(
            ":shipment_id" => $lCShipment_row_id,
        );

        return $this->assistant->crud->retriever("lc_shipment_items",$columns,$sql,$data,true);

    }

    public function total_item_by_status($lCShipment_row_id,$status=1){
        $sql = " 
        where lc_shipment_items.shipment_id = :shipment_id and status = :status";
        $data = array(
            ":shipment_id" => $lCShipment_row_id,
            ":status" => $status,
        );

        return $this->assistant->crud->data_counter("lc_shipment_items",$sql,$data);

    }


    public function get_lc_shipment_items_by_ids($lCShipment_item_row_ids){
        $columns = $this->assistant->crud->columns_by_model(new App\LCShipmentItem\Model\LCShipmentItemDraftView());
        $join_ids = $this->assistant->crud->sql_in_maker($lCShipment_item_row_ids);
        $sql = " 
        left join branch_items on branch_items.branch_item_id = lc_shipment_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        
        where lc_shipment_items.id in($join_ids) and branch_items.branch_id = :branch_id ";
        $data = array(
            ":branch_id" => $this->assistant->client->logged_branch_id(),
        );

        return $this->assistant->crud->retriever("lc_shipment_items",$columns,$sql,$data,true);

    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $shipment_id = $requirement['shipment_id'] ?? 0;
        $include_ids = $requirement['include_ids'] ?? '';
        $lCShipment_to_invoice = $requirement['lCShipment_to_invoice'] ?? false;

        if (gettype($include_ids) != 'array'){
            $include_ids = (new ArrayAction())->remove_empty_elements(explode(",",$include_ids));
        }
        $data_table = new DataTable("lc_shipment_items");
        try{
            $data_table->column_update("item_name", "items.name");
            $data_table->column_update("customer_name", "profiles.name");
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\LCShipmentItem\Model\LCShipmentItemDataTableView());

        $sql = "
        left join branch_items on branch_items.branch_item_id = lc_shipment_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join item_units on item_units.id = lc_shipment_items.unit_id  
        left join profiles on profiles.user_id = lc_shipment_items.customer_id 
        left join lc_shipments on lc_shipments.id = lc_shipment_items.shipment_id 
        
        left join bill_purchase_receive_items on lc_shipment_items.id = bill_purchase_receive_items.shipment_item_row_id 
        ";

        $sql .= "where  lc_shipment_items.active != :delete and lc_shipment_items.shipment_id = :shipment_id ";
        $data = array(
            ":delete" => 2,
            ":shipment_id" => $shipment_id,
        );

        if ($lCShipment_to_invoice){
            $data[':pending'] = 1;
        }


        $include_data_sql = $sql;

        if ($data_table->like_sql){
            $sql .= " and $data_table->like_sql";
        }


        if ($include_ids){
            $join_ids = $this->assistant->crud->sql_in_maker($include_ids);
            $include_data_sql .= " and lc_shipment_items.id in($join_ids) ";
        }
        if ($include_ids){
            $join_ids = $this->assistant->crud->sql_in_maker($include_ids);
            $sql .= " and lc_shipment_items.id not in($join_ids) ";
        }


        $sql .= " group by lc_shipment_items.id $data_table->order_sql ";

        $include_data = $data;
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);

        foreach ($debugger->data['data'] as $index => $item){
            $debugger->data['data'][$index]['checked'] = 0;
        }

        if ($include_ids){
            $include_rows = $this->assistant->crud->retriever($data_table->table_name,$columns,$include_data_sql,$include_data,true);

            foreach ($include_rows as $index => $item){
                $include_rows[$index]['checked'] = 1;
            }

            if ($include_rows){
                $debugger->data['data'] = array_merge($include_rows,$debugger->data['data']);
            }
        }

        foreach ($debugger->data['data'] as $index => $item){
            $debugger->data['data'][$index]['time'] = $this->assistant->time->text_date_time("",$item['time']);
        }



        $debugger->status = 1;
        return $debugger;

    }



    public function remove_lc_shipment_items($shipment_id){
        return $this->assistant->crud->deleter("lc_shipment_items","where shipment_id = :shipment_id",array(
            ":shipment_id" => $shipment_id
        ));
    }

    public function update_status($id,$status=1){
        return $this->assistant->crud->modifier("lc_shipment_items","where id = :id",array(
            "updates" => array(
                "status" => $status
            ),
            "condition_data" => array(
                ":id" => $id
            ),
        ));
    }
    public function update_fields($id,$updates){
        return $this->assistant->crud->modifier("lc_shipment_items","where id = :id",array(
            "updates" => $updates,
            "condition_data" => array(
                ":id" => $id
            ),
        ));
    }
    public function claim_update(){
        $debugger = new Debugger();
        try{
            $validation_instance = new DataValidator();
            $rules = [
                'id' => 'required',
//                'claim' => 'required',
            ];

            $validation = $validation_instance->validate($rules,array(

            ));

            if (!$validation->status){
                $debugger->messages = $validation->messages;
                return $debugger;
            }
            else{
                $debugger->status = 1;
            }

            $this->update_fields($_REQUEST['id'],array(
                "claim" => $_REQUEST['claim']
            ));
            $debugger->status = 1;
            $debugger->data = $_REQUEST['claim'];
            $debugger->add_message("LC shipment claim updated");
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }

}