<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 9:39 AM
 */

class ShipmentItem
{
    public $model;
    public $assistant;

    use \App\ShipmentItem\Model\ShipmentItemTrait;
    public function __construct($connection = null)
    {
        $this->model = new App\ShipmentItem\Model\ShipmentItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("shipment_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_shipment_items($shipment_row_id){
        $columns = $this->assistant->crud->columns_by_model(new App\ShipmentItem\Model\ShipmentItemView());
        $sql = " 
        left join items on items.item_id = shipment_items.item_id 
        where shipment_items.shipment_id = :shipment_id";
        $data = array(
            ":shipment_id" => $shipment_row_id,
        );

        return $this->assistant->crud->retriever("shipment_items",$columns,$sql,$data,true);

    }

    public function total_item_by_status($shipment_row_id,$status=1){
        $sql = " 
        where shipment_items.shipment_id = :shipment_id and status = :status";
        $data = array(
            ":shipment_id" => $shipment_row_id,
            ":status" => $status,
        );

        return $this->assistant->crud->data_counter("shipment_items",$sql,$data);

    }


    public function get_shipment_items_by_ids($shipment_item_row_ids){
        $columns = $this->assistant->crud->columns_by_model(new App\ShipmentItem\Model\ShipmentItemDraftView());
        $join_ids = $this->assistant->crud->sql_in_maker($shipment_item_row_ids);
        $sql = " 
        left join items on items.item_id = shipment_items.item_id 
        left join branch_items on branch_items.item_id = shipment_items.item_id 
        where shipment_items.id in($join_ids) and branch_items.branch_id = :branch_id ";
        $data = array(
            ":branch_id" => $this->assistant->client->logged_branch_id(),
        );

        return $this->assistant->crud->retriever("shipment_items",$columns,$sql,$data,true);

    }


    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $shipment_id = $requirement['shipment_id'] ?? 0;
        $include_ids = $requirement['include_ids'] ?? '';
        $shipment_to_invoice = $requirement['shipment_to_invoice'] ?? false;

        if (gettype($include_ids) != 'array'){
            $include_ids = (new ArrayAction())->remove_empty_elements(explode(",",$include_ids));
        }
        $data_table = new DataTable("shipment_items");
        try{
            $data_table->column_update("item_name", "items.name");
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\ShipmentItem\Model\ShipmentItemDataTableView());


        $sql = " left join shipments on shipments.id = shipment_items.shipment_id 
        left join items on items.item_id = shipment_items.item_id 
        ";

        $sql .= "where  shipment_items.active != :delete and shipments.transfer = :pending ";
        $data = array(
            ":delete" => 2,
            ":pending" => 0,
        );
        if ($shipment_id){
            $data[':pending'] = 1;
        }
        if ($shipment_to_invoice){
            $sql .= " and shipment_items.shipment_id = :shipment_id ";
            $data[':shipment_id'] = $shipment_id;
        }


        $include_data_sql = $sql;

        if ($data_table->like_sql){
            $sql .= " and $data_table->like_sql";
        }


        if ($include_ids){
            $join_ids = $this->assistant->crud->sql_in_maker($include_ids);
            $include_data_sql .= " and shipment_items.id in($join_ids) ";
        }
        if ($include_ids){
            $join_ids = $this->assistant->crud->sql_in_maker($include_ids);
            $sql .= " and shipment_items.id not in($join_ids) ";
        }


        $sql .= " $data_table->order_sql ";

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



    public function remove_shipment_items($shipment_id){
        return $this->assistant->crud->deleter("shipment_items","where shipment_id = :shipment_id",array(
            ":shipment_id" => $shipment_id
        ));
    }

    public function update_status($id,$status=1){
        return $this->assistant->crud->modifier("shipment_items","where id = :id",array(
            "updates" => array(
                "status" => $status
            ),
            "condition_data" => array(
                ":id" => $id
            ),
        ));
    }

}