<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class CourierPricingRule
{
    public $model;
    public $assistant;

    use \App\CourierPricingRule\Model\CourierPricingRuleTrait;

    public $rule_items = array();
    public function __construct($connection = null)
    {

        $this->model = new App\CourierPricingRule\Model\CourierPricingRule();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\CourierPricingRule\Model\CourierPricingRuleView());
        $sql = "
        where courier_pricing_rules.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("courier_pricing_rules",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if (!$result){
            $this->time = $this->assistant->time->current_time_stamp();
        }

        $rule_item_instance = new CourierPricingRuleItem($this->assistant->crud->connection);
        $this->rule_items = $rule_item_instance->get_pricing_rule_items($id);

        return true;

    }

    

    public function get_courier_pricing_rule(){
        return $this->assistant->crud->object_vars_by_model(new App\CourierPricingRule\Model\CourierPricingRulePropertyView(),$this);
    }
   
    public function get_courier_pricing_rules($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();

        $search_keyword = $requirement['search_keyword'] ?? '';
        $type = $requirement['type'] ?? '';
        $ids = $requirement['ids'] ?? '';
        if (gettype($ids) != 'array'){
            $ids = explode(",",$ids);
        }

        $ids = $array_instance->remove_empty_elements($ids);

        $columns = $this->assistant->crud->columns_by_model(new App\CourierPricingRule\Model\CourierPricingRuleListView());
        $sql = " where  courier_pricing_rules.active != :delete ";
        $data = array(
            ":delete" => 2,
        );

        if ($type){
            $sql .= " and courier_pricing_rules.type = :type ";
            $data[':type'] = $type;
        }

        if ($search_keyword){
            $sql .= " and (courier_pricing_rules.name like :name) ";
            $data[':name'] = "%".$search_keyword."%";
        }

        if ($ids){
            $join_ids = $this->assistant->crud->sql_in_maker($ids);
            $sql .= " and courier_pricing_rules.id in($join_ids) ";
        }

        $logged_user_type = $this->assistant->client->logged_user_type();

        if ($logged_user_type and $logged_user_type == "admin"){
            $access_instance = new Access($this->assistant->crud->connection);
            $user_id = $this->assistant->client->logged_user_id();

            $permission_courier_pricing_rules = $access_instance->get_accesses($user_id,"permission_courierPricingRule","admin");
            $ids = array();
            foreach ($permission_courier_pricing_rules as $courierPricingRule){
                $ids[] = $courierPricingRule['value'];
            }
            $join_ids = $this->assistant->crud->sql_in_maker($ids);
            $sql .= " and courier_pricing_rules.id in($join_ids) ";
        }

        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_courierPricingRule_types_property();
        $courierPricingRule_types = array();
        foreach ($setting_instance->courierPricingRule_types as $key => $value){
            if ($value){
                $courierPricingRule_types[] = $key;
            }
        }

        if($courierPricingRule_types){
            $join_courierPricingRule_types = $this->assistant->crud->sql_in_maker($courierPricingRule_types);
            $sql .= " and courier_pricing_rules.type in($join_courierPricingRule_types)";
        }


        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("courier_pricing_rules",$columns,$sql,$data,true);
        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $ids ? 0 : 1);
        return $debugger;

    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $data_table = new DataTable("courier_pricing_rules");
        try{
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\CourierPricingRule\Model\CourierPricingRuleListView());

        $sql = " 
         where  courier_pricing_rules.active != :delete and $data_table->like_sql 
         $data_table->order_sql
         ";
        $data = array(
            ":delete" => 2,
        );
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);
        $debugger->status = 1;
        return $debugger;

    }

    public function is_name_exist(){
        $sql = " where name = :name and active != :active ";

        $sql_data = array(
            ":name" => $this->name,
            ":active" => 2,
        );
        /// editable is true name will be with not self user id
        if ($this->id){
            $sql .= " and id != :id";
            $sql_data[":id"] = $this->id;
        }
        return $this->assistant->crud->retriever("courier_pricing_rules","id",$sql,$sql_data);

    }

    public function save_activity($action){
        $activity_instance = new Activity($this->assistant->crud->connection);
        $description = $this->name." ".$action."ed. #".$this->id;
        $activity_instance->user_id = $this->assistant->client->logged_user_id();
        $activity_instance->affected_id = $this->id;
        $activity_instance->description = $description;
        $activity_instance->table_name = "courier_pricing_rules";
        $activity_instance->device = $this->assistant->client->logged_user_device();
        $activity_instance->time = $this->assistant->time->current_time_stamp();
        $activity_instance->link = "courier-pricing-rule/".$this->id;
        $activity_instance->create();
    }

    public function save_items(){
        $pricing_rule_item_instance = new CourierPricingRuleItem($this->assistant->crud->connection);
        foreach ($this->rule_items as $item){
            $pricing_rule_item_instance->rate = $item['rate'];
            $pricing_rule_item_instance->unit = $item['unit'];
            $pricing_rule_item_instance->rule_id = $this->id;
            $pricing_rule_item_instance->time = $this->assistant->time->current_time_stamp();
            $pricing_rule_item_instance->active = 1;
            $pricing_rule_item_instance->create();
        }
        return true;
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
            $this->form_item_data_collection();

            /// নাম duplicate  কিনা চেক করে নিতে হবে। // step 3
            $name_exist = $this->is_name_exist();
            if ($name_exist){
                $debugger_instance->add_message("Name already used");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                $this->assistant->crud->creator("courier_pricing_rules",$this->assistant->crud->prepare_insert_data($this->model,$this));

                $this->id = $this->assistant->crud->last_insert_id();
                $this->save_items();
                //save activity
                $this->save_activity("add");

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

            // যেহেতু edit request তাই Form data এর মধ্যে id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['id'] ?? $this->id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();
            $this->form_item_data_collection();

            /// নাম duplicate  কিনা চেক করে নিতে হবে। // step 3
            $name_exist = $this->is_name_exist();
            if ($name_exist){
                $debugger_instance->add_message("Name already used");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //update courierPricingRule
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("courier_pricing_rules",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array('time')),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));
                (new CourierPricingRuleItem($this->assistant->crud->connection))->delete_rule_items($this->id);
                $this->save_items();

                //save activity
                $this->save_activity("edit");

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


    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'name'                  => 'required',
            'unit' => 'array',
            'unit.*' => 'required|positive_number',
            'rate' => 'array',
            'rate.*' => 'required|positive_number',
        ];
        $rules = array_merge($rules,$update_rules);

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

    public function form_data_collection(){

        $this->active = 0;
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->time = $this->assistant->time->current_time_stamp();

        return true;
    }

    public function form_item_data_collection(){
        $this->rule_items = array();
        foreach ($_REQUEST['unit'] as $index => $unit){
            $this->rule_items[] = array(
                "unit" => $unit,
                "rate" => $_REQUEST['rate'][$index],
            );
        }

        return true;
    }

    public function delete($id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("courier_pricing_rules","where id = :id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":id" => $id
                    )
                ));
                $this->save_activity("delete");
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