<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class LCShipment
{
    public $model;
    public $assistant;

    use \App\LCShipment\Model\LCShipmentTrait;

    public $assigned = 0;

    public $sale = 0;
    public $profit = 0;
    public $total_cost = 0;
    public $items = array();

    public function __construct($connection = null)
    {
        $this->model = new App\LCShipment\Model\LCShipment();
        $this->assistant = new CommonAssistant($connection);
    }

    public function update_properties($id,$basic=false){
        $columns = $this->assistant->crud->columns_by_model(new \App\LCShipment\Model\LCShipmentView());
        $sql = "left join bill_purchases on bill_purchases.drop_shipping_sale_id = lc_shipments.id
        left join documents on documents.document_id =  bill_purchases.document_id 
        where lc_shipments.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("lc_shipments",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($result){
            $this->assigned = 1;

            $this->cnf_cost = $this->assistant->number->amount($this->cnf_cost, 2);
            $this->customs_duty_cost = $this->assistant->number->amount($this->customs_duty_cost, 2);
            $this->air_freight_cost = $this->assistant->number->amount($this->air_freight_cost, 2);
            $this->lc_charge = $this->assistant->number->amount($this->lc_charge, 2);
            $this->lc_value = $this->assistant->number->amount($this->lc_value, 2);
            $this->international_transport_cost = $this->assistant->number->amount($this->international_transport_cost, 2);
            $this->international_warehouse_cost = $this->assistant->number->amount($this->international_warehouse_cost, 2);
            $this->local_transport_cost = $this->assistant->number->amount($this->local_transport_cost, 2);
            $this->local_office_cost = $this->assistant->number->amount($this->local_office_cost, 2);
            $this->local_labor_cost = $this->assistant->number->amount($this->local_labor_cost, 2);
            $this->other_cost = $this->assistant->number->amount($this->other_cost, 2);
            $this->total_sale = $this->assistant->number->amount($this->total_sale, 2);
            $this->exchange_rate = $this->assistant->number->amount($this->exchange_rate, 2);
            if ($this->transfer){
                $this->sale = $this->total_sale;
                $this->total_cost += $this->cnf_cost + $this->customs_duty_cost + $this->air_freight_cost + $this->lc_charge + $this->lc_value + $this->international_transport_cost + $this->international_warehouse_cost + $this->local_transport_cost + $this->local_office_cost + $this->local_labor_cost + $this->other_cost;
                $this->profit = $this->assistant->number->amount($this->sale - $this->total_cost);
            }




        }
        if (!$basic){
            $this->items = (new LCShipmentItem($this->assistant->crud->connection))->get_lc_shipment_items($this->id);

        }

        if (!$this->status_text){
            $this->status_text = "Pending";
        }

        return true;

    }

    public function get_first_entry_date(){
        $sql = " order by issue_date asc 
         limit 1";
        $result = $this->assistant->crud->retriever("lc_shipments","issue_date as date",$sql,array(

        ));
        return $result['date'] ?? date("Y-m-d");
    }


    public function get_last_entry_date(){
        $sql = "
         order by issue_date desc limit 1";
        $result = $this->assistant->crud->retriever("lc_shipments","issue_date as date",$sql,array(

        ));
        return $result['date'] ?? date("Y-m-d");
    }
    public function lCShipment_name($id){
        $sql = "
        where lc_shipments.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("lc_shipments","name",$sql,$data);

        return $result['name'] ?? '';

    }


    public function get_lCShipment(){
        return $this->assistant->crud->object_vars_by_model(new \App\LCShipment\Model\LCShipmentPropertyView(),$this);

    }

    public function create(){
        $create = $this->assistant->crud->creator("lc_shipments",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $create;
    }

    public function new_lCShipment_name(){
        $debugger = new Debugger();
        try{
            $name = "LC Shipment";
            $last_update_instance = new LastUpdate($this->assistant->crud->connection);
            $last_update_instance->update_properties('lCShipment_name',$name);
            $next_amount = intval($last_update_instance->value) + 1;
            $last_update_instance->value = $next_amount;
            $last_update_instance->assign();
            $debugger->data = $name.$next_amount;
            $debugger->status = 1;
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger;

    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();

        $data_table = new DataTable("lc_shipments");
        try{
            $data_table->column_update("supplier_name", "profiles.name");
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\LCShipment\Model\LCShipmentDataTableView());


        $sql = " left join profiles on profiles.user_id = lc_shipments.supplier_id 
    
        ";

        $sql .= "where  lc_shipments.active != :delete and lc_shipments.branch_id = :branch_id ";
        if ($data_table->like_sql){
            $sql .= " and $data_table->like_sql";
        }
        $sql .= " $data_table->order_sql ";
        $data = array(
            ":delete" => 2,
            ":branch_id" => $this->assistant->client->logged_branch_id(),
        );
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);

        foreach ($debugger->data['data'] as $index => $item){
            $debugger->data['data'][$index]['time'] = $this->assistant->time->text_date_time("",$item['time']);
            $debugger->data['data'][$index]['exchange_rate'] = $this->assistant->number->amount($item['exchange_rate'],2);
            $debugger->data['data'][$index]['status_text'] = !$item['status_text'] ? 'Pending' : $item['status_text'];
        }
        $debugger->status = 1;
        return $debugger;

    }

    public function get_shipment_report_data($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $start_date = $requirement['start_date'] ?? '';
        $end_date = $requirement['end_date'] ?? '';

        $supplier_id = $requirement['supplier_id'] ?? '';
        $branch_id = $requirement['branch_id'] ?? '';
        $date_type = $requirement['date_type'] ?? '';

        $dhl = $requirement['dhl'] ?? '';

        $status = $requirement['status'] ?? 'all';
        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_property();
        $settings->update_property();
        $settings->update_item_additional_fields_property();
        $settings->update_required_document_property();
        $settings->set_manufacture_item_additional_field();

        $columns = $this->assistant->crud->columns_by_model(new \App\LCShipment\Model\LCShipmentReportView());
        $sql = "left join bill_purchases on bill_purchases.drop_shipping_sale_id = lc_shipments.id  
        left join documents on documents.document_id = bill_purchases.document_id 
        
        left join profiles as supplier_profile on supplier_profile.user_id = lc_shipments.supplier_id  
        
      
        where  lc_shipments.active != :delete ";
        $data = array(
            ":delete" => 2,
        );

        if ($date_type == 'issue_date'){
            if ($start_date){
                $sql .= " and DATE(lc_shipments.issue_date)>=:start_date ";
                $data[':start_date'] = $start_date;

            }

            if ($end_date){
                $sql .= " and DATE(lc_shipments.issue_date)<=:end_date ";
                $data[':end_date'] = $end_date;

            }
        }
        else{
            if ($start_date){
                $sql .= " and DATE(lc_shipments.time)>=:start_date ";
                $data[':start_date'] = $start_date;

            }

            if ($end_date){
                $sql .= " and DATE(lc_shipments.time)<=:end_date ";
                $data[':end_date'] = $end_date;

            }
        }




        if ($supplier_id){
            $sql .= " and lc_shipments.supplier_id = :supplier_id ";
            $data[':supplier_id'] = $supplier_id;

        }

        if ($branch_id){
            $sql .= " and lc_shipments.branch_id = :branch_id ";
            $data[':branch_id'] = $branch_id;

        }

        if ($dhl){
            $sql .= " and lc_shipments.dhl like :dhl ";
            $data[':dhl'] = "%".$dhl."%";

        }

        if ($status != 'all' and $status != '' ){
            $sql .= " and lc_shipments.status_text = :status_text ";
            $data[':status_text'] = $status;

        }

        if ($limit){
            $sql .= " limit $skip,$limit ";

        }

        $debugger->data = $this->assistant->crud->retriever("lc_shipments",$columns,$sql,$data,true);

        $invoice_total = 0;
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['mark'] = 0;
            if ($date_type == 'issue_date'){
                $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['issue_date']);
            }
            else{
                $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
            }

        }

        $debugger->add_property('bill_total',$invoice_total);


        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", 0 ? 0 : 1);
        return $debugger;

    }



    public function add(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();
            $this->status_text = "Pending";

            if ($this->is_name_exist()){
                $debugger_instance->add_message("Name exist");
            }


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //save ItemSet
                $this->assistant->crud->creator("lc_shipments",$this->assistant->crud->prepare_insert_data($this->model,$this));
                $this->id = $this->assistant->crud->last_insert_id();

                $this->save_lc_shipment_items();

                $debugger_instance->data['id'] = $this->id;

                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }
    public function update(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }

            // যেহেতু edit request তাই Form data এর মধ্যে ItemSet_id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['id'] ?? $this->id,true);


            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            if ($this->is_name_exist()){
                $debugger_instance->add_message("Name exist");
            }

            $purchase = new Purchase($this->assistant->crud->connection);
            $purchase->update_properties_by_lc_shipment($this->id);
            if ($purchase->assigned){
                $debugger_instance->add_message("Not allow for edit for purchase created by confirm");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //update
                $sql = "where id = :id ";
                $exclude_fields = array('time');
                if (!(new Admin($this->assistant->crud->connection))->is_page_component_permitted('shipping_advance_fields') and $this->assistant->client->logged_user_type() == "admin"){
                    $exclude_fields = array_merge($exclude_fields,array(
                    "cnf_cost"
                    ,"customs_duty_cost"
                    ,"air_freight_cost"
                    ,"lc_charge"
                    ,"lc_value"
                    ,"international_transport_cost"
                    ,"international_warehouse_cost"
                    ,"local_transport_cost"
                    ,"local_office_cost"
                    ,"local_labor_cost"
                    ,"other_cost"
                    ,"status_text"
                    ));
                }
                $this->assistant->crud->modifier("lc_shipments",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,$exclude_fields),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));

                if($this->status_text == "Pending"){
                    (new LCShipmentItem($this->assistant->crud->connection))->remove_lc_shipment_items($this->id);
                    $this->save_lc_shipment_items();
                }



                $debugger_instance->data['id'] = $this->id;
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }
    public function save_lc_shipment_items(){
        $item_set_unit_instance =  new LCShipmentItem($this->assistant->crud->connection);
        //save process_status
        $item_set_unit_instance->shipment_id = $this->id;
        foreach (($_REQUEST['branch_item_id'] ?? array()) as $index => $branch_item_id){
            $item_set_unit_instance->branch_item_id = $branch_item_id;
            if (isset($_REQUEST['item_size'])){
                $item_set_unit_instance->branch_item_size_id = $_REQUEST['item_size'][$index];

            }
            if (isset($_REQUEST['item_inventory_type'])){
                $item_set_unit_instance->branch_item_inventory_type_id = $_REQUEST['item_inventory_type'][$index];

            }
            $item_set_unit_instance->quantity = $_REQUEST['quantity'][$index];
            $item_set_unit_instance->unit_id = $_REQUEST['item_unit'][$index];

            $item_set_unit_instance->time = $_REQUEST['time'][$index] ?? '';

            $item_set_unit_instance->lc_price = $_REQUEST['lc_price'][$index] ?? '';
            $item_set_unit_instance->container_number = $_REQUEST['container_number'][$index] ?? '';
            $item_set_unit_instance->variety = $_REQUEST['variety'][$index] ?? '';
            $item_set_unit_instance->bl_number = $_REQUEST['bl_number'][$index] ?? '';
            $item_set_unit_instance->arrival_date = $_REQUEST['arrival_date'][$index] ?? '';
            $item_set_unit_instance->cnf = $_REQUEST['cnf'][$index] ?? '';
            $item_set_unit_instance->dhl = $_REQUEST['dhl'][$index] ?? '';
            $item_set_unit_instance->customer_id = $_REQUEST['customer_id'][$index] ?? '';
            if (!$item_set_unit_instance->time){
                $item_set_unit_instance->time = $this->assistant->time->current_time_stamp();
            }
            $item_set_unit_instance->create();
        }

        return true;
    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'name' => 'required',
            'issue_date' => 'required:date',
            'exchange_rate' => "required|numeric|min:1|positive_number",
            'exchange_currency' => 'required',
            'supplier_id' => 'required',
            'branch_item_id' => 'array|required',
            "branch_item_id.*" => "required",
            "quantity" => "array",
            "quantity.*" => "required|numeric|min:1|positive_number",
            "lc_price" => "array",
            "lc_price.*" => "required|numeric|min:1|positive_number",
            "container_number" => "array",
            "container_number.*" => "required",


        ];

        $validation = $validation_instance->validate($rules,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }


        return $debugger_instance;
    }

    public function is_name_exist(){

        $sql = " where name = :name and active != :active ";

        $sql_data = array(
            ":name" => $this->name,
            ":active" => 2,
        );

        /// editable is true code will be with not self ItemSet id
        if ($this->id){
            $sql .= " and id != :id";
            $sql_data[":id"] = $this->id;
        }
        return $this->assistant->crud->retriever("lc_shipments","id",$sql,$sql_data,false);

    }

    public function form_data_collection(){

        $this->active = 0;
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->time = $this->assistant->time->current_time_stamp();
        $this->branch_id = $this->assistant->client->logged_branch_id();


        $this->cnf_cost = $_REQUEST['cnf_cost'] ?? $this->cnf_cost;
        $this->customs_duty_cost = $_REQUEST['customs_duty_cost'] ?? $this->customs_duty_cost;
        $this->air_freight_cost = $_REQUEST['air_freight_cost'] ?? $this->air_freight_cost;
        $this->lc_charge = $_REQUEST['lc_charge'] ?? $this->lc_charge;
        $this->lc_value = $_REQUEST['lc_value'] ?? $this->lc_value;
        $this->international_transport_cost = $_REQUEST['international_transport_cost'] ?? $this->international_transport_cost;
        $this->international_warehouse_cost = $_REQUEST['international_warehouse_cost'] ?? $this->international_warehouse_cost;
        $this->local_transport_cost = $_REQUEST['local_transport_cost'] ?? $this->local_transport_cost;
        $this->local_office_cost = $_REQUEST['local_office_cost'] ?? $this->local_office_cost;
        $this->local_labor_cost = $_REQUEST['local_labor_cost'] ?? $this->local_labor_cost;
        $this->other_cost = $_REQUEST['other_cost'] ?? $this->other_cost;
        $this->status_text = $_REQUEST['status_text'] ?? $this->status_text;
        $this->supplier_id = $_REQUEST['supplier_id'] ?? $this->supplier_id;
        $this->exchange_rate = $_REQUEST['exchange_rate'] ?? $this->exchange_rate;
        $this->exchange_currency = $_REQUEST['exchange_currency'] ?? $this->exchange_currency;
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $this->dhl = $_REQUEST['dhl'] ?? $this->dhl;


        //// default value 0 assign
        foreach (array("cnf_cost"
                 ,"customs_duty_cost"
                 ,"air_freight_cost"
                 ,"lc_charge"
                 ,"lc_value"
                 ,"international_transport_cost"
                 ,"international_warehouse_cost"
                 ,"local_transport_cost"
                 ,"local_office_cost"
                 ,"local_labor_cost"
                 ,"other_cost"
                 ) as $key){

            if (!$this->$key){
                $this->$key = 0;
            }
        }


        return true;
    }

    public function delete($shipment_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($shipment_id,&$debugger){
                $this->assistant->crud->connection = $transaction->connection;

                $purchase = new Purchase($this->assistant->crud->connection);
                $purchase->update_properties_by_lc_shipment($shipment_id);

                if ($purchase->assigned){
                    $document_instance = new Document($this->assistant->crud->connection);
                    $document_instance->update_properties($purchase->document_id);
                    if ($document_instance->active != 2){
                        $debugger->add_message('Not allow for delete because, Purchase exist');
                        return $debugger;
                    }
                }



                $this->assistant->crud->modifier("lc_shipments","where id = :id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":id" => $shipment_id
                    )
                ));
                $transaction->status = 1;


            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message("Delete successful");
        }
        return $debugger;
    }

    public function update_status($id){
        $status = 0;
        $total_done = (new LCShipmentItem($this->assistant->crud->connection))->total_item_by_status($id);
        $total_pending = (new LCShipmentItem($this->assistant->crud->connection))->total_item_by_status($id,0);

        if ( !$total_pending ){
            $status = 1;
        }
        elseif( $total_done ){
            $status = 3;
        }

        return $this->assistant->crud->modifier("lc_shipments","where id = :id",array(
            "updates" => array(
                "status" => $status
            ),
            "condition_data" => array(
                ":id" => $id
            ),
        ));
    }

    public function update_fields($id,$updates){
        return $this->assistant->crud->modifier("lc_shipments","where id = :id",array(
            "updates" => $updates,
            "condition_data" => array(
                ":id" => $id
            ),
        ));
    }

    public function manual_status_text_update(){
        $debugger = new Debugger();
        try{
            $validation_instance = new DataValidator();
            $rules = [
                'shipment_id' => 'required',
                'status_text' => 'required',
            ];

            $validation = $validation_instance->validate($rules,array(
                "status_text" => "Status required"
            ));

            if (!$validation->status){
                $debugger->messages = $validation->messages;
                return $debugger;
            }
            else{
                $debugger->status = 1;
            }

            $this->update_fields($_REQUEST['shipment_id'],array(
                "status_text" => $_REQUEST['status_text']
            ));
            $debugger->status = 1;
            $debugger->add_message("LC shipment status updated");
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }






}