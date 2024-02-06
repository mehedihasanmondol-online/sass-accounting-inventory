<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/25/2021
 * Time: 4:22 PM
 */

class DocumentBaseStockUpdate
{
    public $model;
    public $assistant;

    use \App\DocumentBaseStock\Model\DocumentBaseStockTrait;

    public $stocks = array();
    public $without_limit_stocks = array();
    public $branch_item_ids = array();
    public $sync_data = array();
    public $update_items = array();

    public $item_per_line = 5;
    public $branch_id = "";
    public $loop = 0;
    public $max_loop = 20;
    public $total_adjusted = 0;
    public $table_name = "document_base_stocks";
    public $adjustable_items = array();

    public $stock_synced_ids = array();


    public function __construct($connection = null,$branch_id,$table_name="")
    {
        $this->model = new App\DocumentBaseStock\Model\DocumentBaseStock();
        $this->assistant = new CommonAssistant($connection);
        $this->branch_id = $branch_id;
        if ($table_name){
            $this->table_name = $table_name;
        }

    }

    public function add_item_requirement($branch_item_id,$amount,$document_element_id,$additional_service_ids,$description,$additional_stock_id,$connector_ids,$batch,$warranty_serial){
        $this->sync_data[] = array(
            "offset" => 0,
            "limit" => $this->item_per_line,
            "status" => 0, /// 1 meaning stock data matched,
            "branch_item_id" => $branch_item_id,
            "additional_stock_id" => $additional_stock_id,
            "batch" => $batch,
            "warranty_serial" => $warranty_serial,
            "expected_amount" => $amount,
            "adjustment_quantity" => $amount,
            "purchase_price" => 0,
            "document_element_id" => $document_element_id,
            "description" => $description,
            "additional_service_ids" => $additional_service_ids,
            "connector_ids" => $connector_ids,
            "adjustment_items" => array(),
        );
    }

    public function sync_stocks(){
        $array_instance = new ArrayAction();

        $columns = $this->assistant->crud->columns_by_model(new App\DocumentBaseStock\Model\DocumentBaseStockView());
        $additional_sql_array = array();

        $this->branch_item_ids = array();
        foreach ($array_instance->query_in_array($this->sync_data,array("expected_amount" => 0),true,">") as $item){
            $offset = $item['offset'];
            $limit = $item['limit'];
            $branch_item_id = $item['branch_item_id'];
            $additional_stock_id = $item['additional_stock_id'];
            $batch = $item['batch'];
            $warranty_serial = $item['warranty_serial'];

            $more_and = "";
            if ($batch){
                $more_and .= " and batch = '$batch' ";
            }
            if ($warranty_serial){
                $more_and .= " and warranty_serial = '$warranty_serial' ";
            }



            $not_in_ids_sql = "";
            if ($this->stock_synced_ids){
                $join_synced_ids = $this->assistant->crud->sql_in_maker($this->stock_synced_ids);
                $not_in_ids_sql .= " and id not in ($join_synced_ids) ";
            }
            $additional_sql_array[] = " id in( select id from (
            select id from $this->table_name where branch_item_id = '$branch_item_id' $not_in_ids_sql and additional_stock_id = '$additional_stock_id' $more_and and stock > '0' and branch_id = '$this->branch_id' limit $limit 
             ) as ids )";

            $this->branch_item_ids[] = $item['branch_item_id'];

        }

        $additional_sql = join(" or ",$additional_sql_array);


        if ($this->branch_item_ids){
            $sql = " where $additional_sql ";
            $data = array(
                ":empty" => 0,
            );

            if (isset($_REQUEST['cogs_document_id'])){
                $cogs_document_ids = $this->assistant->crud->sql_in_maker(explode(",",$_REQUEST['cogs_document_id']));
                $sql .= " and document_id in($cogs_document_ids) ";
            }

            $this->stocks = $this->assistant->crud->retriever($this->table_name,$columns,$sql,$data,true);
            foreach ($this->stocks as $index => $db_stock){
                $this->stocks[$index]['stock'] = $this->assistant->number->amount($db_stock['stock']);
                $this->stock_synced_ids[] = $db_stock['id'];
            }
        }
        else{
            $this->stocks = array();
        }

        return true;

    }
    public function sync_stocks_without_limit(){
        $array_instance = new ArrayAction();

        $columns = $this->assistant->crud->columns_by_model(new App\DocumentBaseStock\Model\DocumentBaseStockView());
        $additional_sql_array = array();

        $this->branch_item_ids = array();
        foreach ($array_instance->query_in_array($this->sync_data,array("expected_amount" => 0),true,">") as $item){
            $offset = $item['offset'];
            $limit = $item['limit'];
            $branch_item_id = $item['branch_item_id'];
            $additional_stock_id = $item['additional_stock_id'];
            $batch = $item['batch'];
            $warranty_serial = $item['warranty_serial'];

            $more_and = "";
            if ($batch){
                $more_and .= " and batch = '$batch' ";
            }
            if ($warranty_serial){
                $more_and .= " and warranty_serial = '$warranty_serial' ";
            }

            $additional_sql_array[] = " id in( select id from (
            select id from $this->table_name where branch_item_id = '$branch_item_id' and additional_stock_id = '$additional_stock_id' $more_and and stock > '0' and branch_id = '$this->branch_id'  
             ) as ids )";

            $this->branch_item_ids[] = $item['branch_item_id'];

        }

        $additional_sql = join(" or ",$additional_sql_array);


        if ($this->branch_item_ids){
            $sql = " where $additional_sql ";
            $data = array(
                ":empty" => 0,
            );

            $this->without_limit_stocks = $this->assistant->crud->retriever($this->table_name,$columns,$sql,$data,true);
            foreach ($this->without_limit_stocks as $index => $db_stock){
                $this->without_limit_stocks[$index]['stock'] = $this->assistant->number->amount($db_stock['stock']);
            }
        }
        else{
            $this->without_limit_stocks = array();
        }

        return true;

    }


    public function update(){
//        $this->assistant->print_line("------------------------------------------------update document base stock-----------------------------------------------");

//        $this->assistant->print_array($this->sync_data);
        foreach ($this->sync_data as $sd_index => $data){
            foreach ($data['adjustment_items'] as $adi_index => $item){
                $this->assistant->crud->modifier($this->table_name,"stock = stock - :amount where id = :id",$item);
                unset($this->sync_data[$sd_index]['adjustment_items'][$adi_index]);
            }
        }
    }
}