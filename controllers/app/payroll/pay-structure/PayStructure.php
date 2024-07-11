<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/16/2021
 * Time: 11:10 AM
 */

class PayStructure
{
    public $model;
    public $assistant;

    use \App\PayStructure\Model\PayStructureTrait;

    public $items = array();
    public $late_pay_off_rules = array();
    public $early_out_pay_off_rules = array();
    public $over_time_pay_off_rules = array();

    public $assigned = 0;
    public function __construct($connection = null)
    {
        $this->model = new App\PayStructure\Model\PayStructure();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\PayStructure\Model\PayStructureView());
        $sql = "left join tags as designation_tag on designation_tag.id = pay_structure_templates.designation 
        where pay_structure_templates.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("pay_structure_templates",$columns,$sql,$data);

        if ($result){
            $this->assigned = 1;
        }

        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        $this->items = (new PayStructureItem($this->assistant->crud->connection))->get_pay_structure_template_items_list($this->id);

        $late_pay_rule_instance = new LatePayOffRule($this->assistant->crud->connection);
        $early_out_pay_rule_instance = new EarlyOutPayOffRule($this->assistant->crud->connection);
        $over_time_pay_rule_instance = new OverTimePayOffRule($this->assistant->crud->connection);
        /// promotion rules
        $this->late_pay_off_rules = $late_pay_rule_instance->get_promotion_rules($this->id);
        $this->early_out_pay_off_rules = $early_out_pay_rule_instance->get_promotion_rules($this->id);
        $this->over_time_pay_off_rules = $over_time_pay_rule_instance->get_promotion_rules($this->id);


        return true;

    }
    public function basic_update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\PayStructure\Model\PayStructureView());
        $sql = "left join tags as designation_tag on designation_tag.id = pay_structure_templates.designation 
        where pay_structure_templates.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("pay_structure_templates",$columns,$sql,$data);

        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }



    public function get_structure_id_by_designation($designation_id){
        $sql = "
         where designation = :designation and active = :active and user_id = :user_id ";

        $sql_data = array(
            ":designation" => $designation_id,
            ":active" => 1,
            ":user_id" => '',
        );

        $result = $this->assistant->crud->retriever("pay_structure_templates","id",$sql,$sql_data);
        return $result['id'] ?? '';
    }



    public function get_pay_structure_template(){
        return $this->assistant->crud->object_vars_by_model(new App\PayStructure\Model\PayStructurePropertyView(),$this);

    }


    public function get_multiple_item_pay_structure_templates($ids){
        if (gettype($ids) != 'array'){
            $ids = explode(",",$ids);
        }
        $join_ids = $this->assistant->crud->sql_in_maker($ids);
        $columns = $this->assistant->crud->columns_by_model(new \App\PayStructure\Model\PayStructureView());
        $sql = "
        where pay_structure_templates.id in($join_ids) and pay_structure_templates.active = :active ";
        $data = array(
            ":active" => 1,
        );
        if (!$ids){
            return array();
        }
        return $this->assistant->crud->retriever("pay_structure_templates",$columns,$sql,$data,true);
    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();

        $data_table = new DataTable("pay_structure_templates");
        try{
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new App\PayStructure\Model\PayStructureDataTableView());

        $sql = "where  pay_structure_templates.active != :delete and pay_structure_templates.visibility = :visibility  ";
        if ($data_table->like_sql){
            $sql .= " and $data_table->like_sql";
        }
        $sql .= " $data_table->order_sql ";
        $data = array(
            ":delete" => 2,
            ":visibility" => 1,
        );
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);

        $PayStructure_ids = array();
        foreach ($debugger->data['data'] as $index => $PayStructure){
            $PayStructure_ids[] = $PayStructure['id'];
            $debugger->data['data'][$index]['time'] = $this->assistant->time->text_date_time("",$PayStructure['time']);

        }

        $debugger->status = 1;
        return $debugger;

    }



    public function estimate_pay_structure_templates($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $search_keyword = $requirement['search_keyword'] ?? '';
        $search_keyword = trim($search_keyword);
        $PayStructure_ids = $requirement['PayStructure_ids'] ?? '';
        if (gettype($PayStructure_ids) != 'array'){
            $PayStructure_ids = explode(",",$PayStructure_ids);
        }

        $PayStructure_ids = $array_instance->remove_empty_elements($PayStructure_ids);

        $sql = " 
       
         where pay_structure_templates.active = :active and 
        (
        pay_structure_templates.name like :name_keyword
        
        ) 
        ";


        $sql_data = array(
            ":active" => 1,
            ":name_keyword" => "%".$search_keyword."%",
        );

        if ($PayStructure_ids){
            $join_PayStructure_ids = $this->assistant->crud->sql_in_maker($PayStructure_ids);
            $sql .= " and pay_structure_templates.id in($join_PayStructure_ids) ";
        }


        $sql .= "  limit $skip,$limit ";

        $columns = $this->assistant->crud->columns_by_model(new App\PayStructure\Model\PayStructureView());
        $debugger->data = $this->assistant->crud->retriever("pay_structure_templates",$columns,$sql,$sql_data,true);

        $debugger->status = 1;
        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $PayStructure_ids ? 0 : 1);

        return $debugger;
    }

    public function save_dependable_late_pay_off_rules(){
        $_REQUEST['item_id'] = $this->id;
        return (new LatePayOffRule($this->assistant->crud->connection))->promotion_assign();
    }
    public function save_dependable_early_out_pay_off_rules(){
        $_REQUEST['item_id'] = $this->id;
        return (new EarlyOutPayOffRule($this->assistant->crud->connection))->promotion_assign();
    }
    public function save_dependable_over_time_pay_off_rules(){
        $_REQUEST['item_id'] = $this->id;
        return (new OverTimePayOffRule($this->assistant->crud->connection))->promotion_assign();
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

            if ($this->is_title_exist()){
                $debugger_instance->add_message("Title exist");
            }


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //save PayStructure
                $this->assistant->crud->creator("pay_structure_templates",$this->assistant->crud->prepare_insert_data($this->model,$this));
                $this->id = $this->assistant->crud->last_insert_id();

                $this->save_template_items();

                $save_dependable_rules = $this->save_dependable_late_pay_off_rules();
                if (!$save_dependable_rules->status){
                    $debugger_instance->merge_issues_from_other($save_dependable_rules);
                }

                $save_dependable_rules = $this->save_dependable_early_out_pay_off_rules();
                if (!$save_dependable_rules->status){
                    $debugger_instance->merge_issues_from_other($save_dependable_rules);
                }

                $save_dependable_rules = $this->save_dependable_over_time_pay_off_rules();
                if (!$save_dependable_rules->status){
                    $debugger_instance->merge_issues_from_other($save_dependable_rules);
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
    public function update(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }

            // যেহেতু edit request তাই Form data এর মধ্যে PayStructure_id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['id'] ?? $this->id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            if ($this->is_title_exist()){
                $debugger_instance->add_message("Title exist");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                if ($this->user_id){
                    $admin_instance = new Admin($transaction->connection);
                    $admin_instance->basic_update_properties($this->user_id);
                    if (!$admin_instance->pay_structure_template_id){
                        $this->title .= " - ". $admin_instance->name." - ".$admin_instance->designation;
                        $this->visibility = 0;
                        //save PayStructure
                        $this->assistant->crud->creator("pay_structure_templates",$this->assistant->crud->prepare_insert_data($this->model,$this));
                        $this->id = $this->assistant->crud->last_insert_id();


                        $admin_instance->pay_structure_update($this->id,$this->user_id);

                    }
                    $debugger_instance->data['profile_id'] = $admin_instance->member_id;
                }

                //update PayStructure
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("pay_structure_templates",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array('time')),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));

                (new PayStructureItem($this->assistant->crud->connection))->delete_pay_structure_template_items($this->id);
                $this->save_template_items();

                $save_dependable_rules = $this->save_dependable_late_pay_off_rules();
                if (!$save_dependable_rules->status){
                    $debugger_instance->merge_issues_from_other($save_dependable_rules);
                }

                $save_dependable_rules = $this->save_dependable_early_out_pay_off_rules();
                if (!$save_dependable_rules->status){
                    $debugger_instance->merge_issues_from_other($save_dependable_rules);
                }
                
                $save_dependable_rules = $this->save_dependable_over_time_pay_off_rules();
                if (!$save_dependable_rules->status){
                    $debugger_instance->merge_issues_from_other($save_dependable_rules);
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

    public function save_template_items(){
        $template_item_instance =  new PayStructureItem($this->assistant->crud->connection);
        //save process_status
        $template_item_instance->template_id = $this->id;
        $found = 0;
        foreach (($_REQUEST['service_title'] ?? array()) as $index => $service_title){
            if ($service_title and $_REQUEST['cost_type'][$index] and $_REQUEST['amount'][$index] and $_REQUEST['calculation_type'][$index]){
                $template_item_instance->service_title = $service_title;
                $template_item_instance->cost_type = $_REQUEST['cost_type'][$index];
                $template_item_instance->amount = $_REQUEST['amount'][$index];
                $template_item_instance->calculation_type = $_REQUEST['calculation_type'][$index];
                $template_item_instance->create();
                $found = 1;
            }

        }

    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'title' => 'required',
            'basic_amount' => 'required',
            'service_hour' => 'required',
            'designation' => 'required',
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

    public function is_title_exist(){
   
        $sql = " where title = :title and active != :active ";

        $sql_data = array(
            ":title" => $this->title,
            ":active" => 2,
        );

        /// editable is true code will be with not self PayStructure id
        if ($this->id){
            $sql .= " and id != :id";
            $sql_data[":id"] = $this->id;
        }

        $sql .= " and user_id = :user_id";
        $sql_data[":user_id"] = $this->user_id;


        return $this->assistant->crud->retriever("pay_structure_templates","id",$sql,$sql_data,false);

    }

    public function form_data_collection(){
        $this->late_pay_off_rule_status = 0;
        $this->early_out_pay_off_rule_status = 0;
        $this->over_time_pay_off_rule_status = 0;
        $this->attendance_bonus_status = 0;
        $this->extra_benefit_status = 0;
        $this->active = 0;
        $this->visibility = 1;
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->title = $_REQUEST['title'] ?? $this->title;
        $this->basic_amount = $_REQUEST['basic_amount'] ?? $this->basic_amount;
        $this->service_hour = $_REQUEST['service_hour'] ?? $this->service_hour;
        $this->designation = $_REQUEST['designation'] ?? $this->designation;
        $this->late_pay_off_rule_status = $_REQUEST['late_pay_off_rule_status'] ?? $this->late_pay_off_rule_status;
        $this->late_pay_off_rule_category = $_REQUEST['late_pay_off_rule_category'] ?? $this->late_pay_off_rule_category;
        $this->early_out_pay_off_rule_status = $_REQUEST['early_out_pay_off_rule_status'] ?? $this->early_out_pay_off_rule_status;
        $this->early_out_pay_off_rule_category = $_REQUEST['early_out_pay_off_rule_category'] ?? $this->early_out_pay_off_rule_category;
        $this->over_time_pay_off_rule_category = $_REQUEST['over_time_pay_off_rule_category'] ?? $this->over_time_pay_off_rule_category;
        $this->over_time_pay_off_rule_status = $_REQUEST['over_time_pay_off_rule_status'] ?? $this->over_time_pay_off_rule_status;
        $this->user_id = $_REQUEST['user_id'] ?? $this->user_id;
        $this->attendance_bonus_amount = $_REQUEST['attendance_bonus_amount'] ?? $this->attendance_bonus_amount;
        $this->attendance_bonus_day = $_REQUEST['attendance_bonus_day'] ?? $this->attendance_bonus_day;
        $this->attendance_bonus_status = $_REQUEST['attendance_bonus_status'] ?? $this->attendance_bonus_status;

        $this->extra_benefit_amount = $_REQUEST['extra_benefit_amount'] ?? $this->extra_benefit_amount;
        $this->extra_benefit_hour = $_REQUEST['extra_benefit_hour'] ?? $this->extra_benefit_hour;
        $this->extra_benefit_status = $_REQUEST['extra_benefit_status'] ?? $this->extra_benefit_status;

        $this->time = $this->assistant->time->current_time_stamp();

        if ($this->user_id){
            $this->visibility = 0;
        }


        return true;
    }
    public function delete($PayStructure_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($PayStructure_id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("pay_structure_templates","where id = :id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":id" => $PayStructure_id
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