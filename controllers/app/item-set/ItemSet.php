<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/16/2021
 * Time: 11:10 AM
 */

class ItemSet
{
    public $model;
    public $assistant;

    use \App\ItemSet\Model\ItemSetTrait;

    public $set_units = array();
    public $qrcode_blob = "";
    public $set_name_prefix = "IS-";
    public function __construct($connection = null)
    {
        $this->model = new App\ItemSet\Model\ItemSet();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\ItemSet\Model\ItemSetView());
        $sql = "
        where item_sets.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("item_sets",$columns,$sql,$data);

        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        $this->set_units = (new ItemSetUnit($this->assistant->crud->connection))->get_item_set_units_list($this->id);

        return true;

    }

    public function get_item_set_by_qrcode($qrcode){
        $columns = $this->assistant->crud->columns_by_model(new App\ItemSet\Model\ItemSetView());
        $sql = "
        where item_sets.qrcode = :qrcode and item_sets.active = :active";
        $data = array(
            ":qrcode" => $qrcode,
            ":active" => 1,
        );

        return $this->assistant->crud->retriever("item_sets",$columns,$sql,$data);

    }




    public function get_item_set(){
        $this->qrcode_blob = $this->qrcode ? (new EncryptAction())->qrcode_generator($this->qrcode) : '';
        return $this->assistant->crud->object_vars_by_model(new App\ItemSet\Model\ItemSetPropertyView(),$this);

    }

    public function new_set_name(){
        $debugger = new Debugger();
        try{
            $name = "Set";
            $last_update_instance = new LastUpdate($this->assistant->crud->connection);
            $last_update_instance->update_properties('item_set_name',$name);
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

    public function get_multiple_item_item_sets($ids){
        if (gettype($ids) != 'array'){
            $ids = explode(",",$ids);
        }
        $join_ids = $this->assistant->crud->sql_in_maker($ids);
        $columns = $this->assistant->crud->columns_by_model(new \App\ItemSet\Model\ItemSetView());
        $sql = "
        where item_sets.id in($join_ids) and item_sets.active = :active ";
        $data = array(
            ":active" => 1,
        );
        if (!$ids){
            return array();
        }
        return $this->assistant->crud->retriever("item_sets",$columns,$sql,$data,true);
    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $enrolment_data = $requirement['enrolment_data'] ?? 0;

        $data_table = new DataTable("item_sets");
        try{
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new App\ItemSet\Model\ItemSetDataTableView());


        $sql = " 
    
        ";

        $sql .= "where  item_sets.active != :delete ";
        if ($data_table->like_sql){
            $sql .= " and $data_table->like_sql";
        }
        $sql .= " $data_table->order_sql ";
        $data = array(
            ":delete" => 2,
        );
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);

        $itemSet_ids = array();
        foreach ($debugger->data['data'] as $itemSet){
            $itemSet_ids[] = $itemSet['id'];

        }

//        $process_status_list = (new ItemSetUnit($this->assistant->crud->connection))->get_multiple_itemSet_process_status($itemSet_ids);
//
//        foreach ($debugger->data['data'] as $index => $itemSet){
//            $process_status_names = array();
//            $filter = $array_instance->query_in_array($process_status_list, array(
//                "itemSet_id" => $itemSet['id']
//            ), true);
//            foreach ($filter as $process_status) {
//                $process_status_names[] = $process_status['process_status'];
//            }
//            if (!$process_status_names) {
//                $process_status_names[] = "";
//            }
//            $process_status = join(", ", $process_status_names);
//            $debugger->data['data'][$index]['process_status'] = $process_status;
//            $debugger->data['data'][$index]['cost'] = $this->assistant->number->amount($itemSet['cost'],2);
//
//
//        }

        $debugger->status = 1;
        return $debugger;

    }

    public function estimate_item_sets($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $search_keyword = $requirement['search_keyword'] ?? '';
        $search_keyword = trim($search_keyword);
        $itemSet_ids = $requirement['itemSet_ids'] ?? '';
        if (gettype($itemSet_ids) != 'array'){
            $itemSet_ids = explode(",",$itemSet_ids);
        }

        $itemSet_ids = $array_instance->remove_empty_elements($itemSet_ids);

        $sql = " 
       
         where item_sets.active = :active and 
        (
        item_sets.name like :name_keyword
        
        ) 
        ";


        $sql_data = array(
            ":active" => 1,
            ":name_keyword" => "%".$search_keyword."%",
        );

        if ($itemSet_ids){
            $join_itemSet_ids = $this->assistant->crud->sql_in_maker($itemSet_ids);
            $sql .= " and item_sets.id in($join_itemSet_ids) ";
        }


        $sql .= "  limit $skip,$limit ";

        $columns = $this->assistant->crud->columns_by_model(new App\ItemSet\Model\ItemSetView());
        $debugger->data = $this->assistant->crud->retriever("item_sets",$columns,$sql,$sql_data,true);


        $search_itemSet_ids = array();
        foreach ($debugger->data as $itemSet) {
            $search_itemSet_ids[] = $itemSet['id'];

        }

        $process_status_list = (new ItemSetUnit($this->assistant->crud->connection))->get_multiple_itemSet_process_status($search_itemSet_ids);

        foreach ($debugger->data as $index => $itemSet){
            $debugger->data[$index]['cost'] = $this->assistant->number->amount($itemSet['cost'],2);
            $debugger->data[$index]['process_status'] = $filter = $array_instance->query_in_array($process_status_list, array(
                "itemSet_id" => $itemSet['id']
            ), true);


        }

        $debugger->status = 1;
        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $itemSet_ids ? 0 : 1);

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
            $this->qrcode = $this->set_name_prefix.$this->name;

            if ($this->is_name_exist()){
                $debugger_instance->add_message("Name exist");
            }


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //save ItemSet
                $this->assistant->crud->creator("item_sets",$this->assistant->crud->prepare_insert_data($this->model,$this));
                $this->id = $this->assistant->crud->last_insert_id();

                $this->save_set_units();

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
            $this->update_properties($_REQUEST['id'] ?? $this->id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            if ($this->is_name_exist()){
                $debugger_instance->add_message("Name exist");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                //update ItemSet
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("item_sets",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array('time')),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));

                (new ItemSetUnit($this->assistant->crud->connection))->delete_item_set_units($this->id);
                $this->save_set_units();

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
    public function save_set_units(){
        $item_set_unit_instance =  new ItemSetUnit($this->assistant->crud->connection);
        //save process_status
        $item_set_unit_instance->item_set_id = $this->id;
        foreach (($_REQUEST['branch_item_id'] ?? array()) as $index => $branch_item_id){
            $item_set_unit_instance->branch_item_id = $branch_item_id;
            $item_set_unit_instance->quantity = $_REQUEST['quantity'][$index];
            $item_set_unit_instance->create();
        }

        return true;
    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'name' => 'required',
            'branch_item_id' => 'array|required',
            "branch_item_id.*" => "required",
//            "rate" => "array",
//            "rate.*" => "required|numeric|min:1|positive_number",
            "quantity" => "array",
            "quantity.*" => "required|numeric|min:1|positive_number",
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
        return $this->assistant->crud->retriever("item_sets","id",$sql,$sql_data,false);

    }

    public function form_data_collection(){

        $this->active = 0;
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->time = $this->assistant->time->current_time_stamp();

        return true;
    }
   public function delete($ItemSet_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($ItemSet_id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("item_sets","where id = :id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":id" => $ItemSet_id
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
}