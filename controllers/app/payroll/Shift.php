<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class Shift
{
    public $model;
    public $assistant;

    use \App\Shift\Model\ShiftTrait;

    public $times = array();
    public $assigned = 0;
    public function __construct($connection = null)
    {

        $this->model = new App\Shift\Model\Shift();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id, $twelve_hour_format=false){
        $columns = $this->assistant->crud->columns_by_model(new App\Shift\Model\ShiftView());
        $sql = "  
        where shifts.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("shifts",$columns,$sql,$data);

        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }

        if (!$result){
            $this->time = $this->assistant->time->current_time_stamp();
        }
        $this->times = (new ShiftSetting($this->assistant->crud->connection))->get_shift_settings($this->id);
        if ($twelve_hour_format){
            foreach ($this->times as $index => $time){
                $this->times[$index]['in_time'] = date("h:i A", strtotime($time['in_time']));
                $this->times[$index]['in_from_scan_time'] = date("h:i A", strtotime($time['in_from_scan_time']));
                $this->times[$index]['in_to_scan_time'] = date("h:i A", strtotime($time['in_to_scan_time']));
                
                $this->times[$index]['out_time'] = date("h:i A", strtotime($time['out_time']));
                $this->times[$index]['out_from_scan_time'] = date("h:i A", strtotime($time['out_from_scan_time']));
                $this->times[$index]['out_to_scan_time'] = date("h:i A", strtotime($time['out_to_scan_time']));

//                if ($time['tea_break_out_time']){
//                    $this->times[$index]['tea_break_out_time'] = date("h:i A", strtotime($time['tea_break_out_time']));
//                }
                if ($time['tea_break_out_from_scan_time']){
                    $this->times[$index]['tea_break_out_from_scan_time'] = date("h:i A", strtotime($time['tea_break_out_from_scan_time']));
                }
                if ($time['tea_break_out_to_scan_time']){
                    $this->times[$index]['tea_break_out_to_scan_time'] = date("h:i A", strtotime($time['tea_break_out_to_scan_time']));
                }

//                if ($time['lunch_break_out_time']){
//                    $this->times[$index]['lunch_break_out_time'] = date("h:i A", strtotime($time['lunch_break_out_time']));
//                }
                if ($time['lunch_break_out_from_scan_time']){
                    $this->times[$index]['lunch_break_out_from_scan_time'] = date("h:i A", strtotime($time['lunch_break_out_from_scan_time']));
                }
                if ($time['lunch_break_out_to_scan_time']){
                    $this->times[$index]['lunch_break_out_to_scan_time'] = date("h:i A", strtotime($time['lunch_break_out_to_scan_time']));
                }




                
                
                
            }
        }

        return true;

    }

    public function get_user_shift_name($user_id){
        $debugger = new Debugger();
        $user_institute = new UserInstitute($this->assistant->crud->connection);
        $user_institute->update_properties($user_id);

        $shift = new Shift($this->assistant->crud->connection);
        $shift->update_basic_properties($user_institute->shift_id);
        $debugger->data = $shift->name;
        if ($debugger->data){
            $debugger->status = 1;
        }

        return $debugger;
    }

    public function update_basic_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\Shift\Model\ShiftView());
        $sql = "  
        where shifts.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("shifts",$columns,$sql,$data);

        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }

        return true;

    }

    public function update_basic_properties_by_name($name){
        $columns = $this->assistant->crud->columns_by_model(new App\Shift\Model\ShiftView());
        $sql = "  
        where shifts.name = :name";
        $data = array(
            ":name" => $name,
        );

        $result = $this->assistant->crud->retriever("shifts",$columns,$sql,$data);

        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }

        return true;

    }




    

    public function get_shift(){
        return $this->assistant->crud->object_vars_by_model(new App\Shift\Model\ShiftPropertyView(),$this);
    }
    
    public function get_shifts($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();

        $search_keyword = $requirement['search_keyword'] ?? '';
        $institute_id = $requirement['institute_id'] ?? '';
        $ids = $requirement['ids'] ?? '';
        if (gettype($ids) != 'array'){
            $ids = explode(",",$ids);
        }

        $ids = $array_instance->remove_empty_elements($ids);

        $columns = $this->assistant->crud->columns_by_model(new App\Shift\Model\ShiftListView());
        $sql = "left join institute_shifts on institute_shifts.shift_id = shifts.id 
         where  shifts.active != :delete ";
        $data = array(
            ":delete" => 2,
        );



        if ($institute_id){
            $sql .= " and institute_shifts.institute_id = :institute_id ";
            $data[':institute_id'] = $institute_id;
        }


        if ($search_keyword){
            $sql .= " and (shifts.name like :name) ";
            $data[':name'] = "%".$search_keyword."%";
        }

        if ($ids){
            $join_ids = $this->assistant->crud->sql_in_maker($ids);
            $sql .= " and shifts.id in($join_ids) ";
        }

        $sql .= "group by shifts.id ";


        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("shifts",$columns,$sql,$data,true);
        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $ids ? 0 : 1);
        return $debugger;

    }


    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $data_table = new DataTable("shifts");
        try{
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\Shift\Model\ShiftDataTableView());

        $sql = "where  shifts.active != :delete
         ";
        $data = array(
            ":delete" => 2,
        );

        if ($data_table->like_sql){
            $sql .= " and $data_table->like_sql ";
        }

        $sql .= " 
         $data_table->order_sql ";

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
        return $this->assistant->crud->retriever("shifts","id",$sql,$sql_data);

    }



    public function save_activity($action){
        $activity_instance = new Activity($this->assistant->crud->connection);
        $description = $this->name." ".$action."ed. #".$this->id;
        $activity_instance->user_id = $this->assistant->client->logged_user_id();
        $activity_instance->affected_id = $this->id;
        $activity_instance->description = $description;
        $activity_instance->table_name = "shifts";
        $activity_instance->device = $this->assistant->client->logged_user_device();
        $activity_instance->time = $this->assistant->time->current_time_stamp();
        $activity_instance->link = "shift/".$this->id;
        $activity_instance->create();
    }

    public function save_shift_data(){
        //// cron add by settings times

        $server_domain = $this->assistant->client->main_domain();
        $cron_instance = new CronReport($this->assistant->crud->connection);



        foreach ($_REQUEST['in_time'] as $index => $value){
            $shift_setting_instance = new ShiftSetting($this->assistant->crud->connection);
            $shift_setting_instance->in_time = date("H:i", strtotime($_REQUEST['in_time'][$index]));
            $shift_setting_instance->in_from_scan_time = date("H:i", strtotime($_REQUEST['in_from_scan_time'][$index]));
            $shift_setting_instance->in_to_scan_time = date("H:i", strtotime($_REQUEST['in_to_scan_time'][$index]));
            $shift_setting_instance->in_late = $_REQUEST['in_late'][$index];

            $shift_setting_instance->out_time = date("H:i", strtotime($_REQUEST['out_time'][$index]));
            $shift_setting_instance->out_from_scan_time = date("H:i", strtotime($_REQUEST['out_from_scan_time'][$index]));
            $shift_setting_instance->out_to_scan_time = date("H:i", strtotime($_REQUEST['out_to_scan_time'][$index]));
            $shift_setting_instance->out_early = $_REQUEST['out_early'][$index];
            

//            if ($_REQUEST['tea_break_out_time'][$index]){
//                $shift_setting_instance->tea_break_out_time = date("H:i", strtotime($_REQUEST['tea_break_out_time'][$index]));
//
//            }
            if ($_REQUEST['tea_break_out_from_scan_time'][$index]){
                $shift_setting_instance->tea_break_out_from_scan_time = date("H:i", strtotime($_REQUEST['tea_break_out_from_scan_time'][$index]));

            }
            if ($_REQUEST['tea_break_out_to_scan_time'][$index]){
                $shift_setting_instance->tea_break_out_to_scan_time = date("H:i", strtotime($_REQUEST['tea_break_out_to_scan_time'][$index]));

            }
            
//            if ($_REQUEST['tea_break_in_time'][$index]){
//                $shift_setting_instance->tea_break_in_time = date("H:i", strtotime($_REQUEST['tea_break_in_time'][$index]));
//
//            }
            if ($_REQUEST['tea_break_in_from_scan_time'][$index]){
                $shift_setting_instance->tea_break_in_from_scan_time = date("H:i", strtotime($_REQUEST['tea_break_in_from_scan_time'][$index]));

            }
            if ($_REQUEST['tea_break_in_to_scan_time'][$index]){
                $shift_setting_instance->tea_break_in_to_scan_time = date("H:i", strtotime($_REQUEST['tea_break_in_to_scan_time'][$index]));

            }
            

//            $shift_setting_instance->tea_break_in_early = $_REQUEST['tea_break_in_early'][$index];
//            $shift_setting_instance->tea_break_out_late = $_REQUEST['tea_break_out_late'][$index];

//            if ($_REQUEST['lunch_break_out_time'][$index]){
//                $shift_setting_instance->lunch_break_out_time = date("H:i", strtotime($_REQUEST['lunch_break_out_time'][$index]));
//
//            }
            if ($_REQUEST['lunch_break_out_from_scan_time'][$index]){
                $shift_setting_instance->lunch_break_out_from_scan_time = date("H:i", strtotime($_REQUEST['lunch_break_out_from_scan_time'][$index]));

            }
            if ($_REQUEST['lunch_break_out_to_scan_time'][$index]){
                $shift_setting_instance->lunch_break_out_to_scan_time = date("H:i", strtotime($_REQUEST['lunch_break_out_to_scan_time'][$index]));

            }

//            if ($_REQUEST['lunch_break_in_time'][$index]){
//                $shift_setting_instance->lunch_break_in_time = date("H:i", strtotime($_REQUEST['lunch_break_in_time'][$index]));
//
//            }
            if ($_REQUEST['lunch_break_in_from_scan_time'][$index]){
                $shift_setting_instance->lunch_break_in_from_scan_time = date("H:i", strtotime($_REQUEST['lunch_break_in_from_scan_time'][$index]));

            }
            if ($_REQUEST['lunch_break_in_to_scan_time'][$index]){
                $shift_setting_instance->lunch_break_in_to_scan_time = date("H:i", strtotime($_REQUEST['lunch_break_in_to_scan_time'][$index]));

            }
            

//            $shift_setting_instance->lunch_break_in_early = $_REQUEST['lunch_break_in_early'][$index];
//            $shift_setting_instance->lunch_break_out_late = $_REQUEST['lunch_break_out_late'][$index];
//
//
            
            

            $shift_setting_instance->day_of_week = $index;
            $shift_setting_instance->shift_id = $this->id;
            $shift_setting_instance->create();

            $cron_type_label = "shift_time_".$index."_".$shift_setting_instance->out_to_scan_time;
            $cron_instance->add_cron_type("Shift time",$cron_type_label,"",
                'php /home/admin/web/'.$server_domain.'/public_html/controllers/cron/shift-time-scheduler.php domain='.$this->assistant->client->main_domain().' shift_id='.$this->id.' day_of_week='.$shift_setting_instance->day_of_week,
                array(
                    "day" => "*",
                    "wday" => $shift_setting_instance->day_of_week,
                    "hour" => date("H", strtotime($shift_setting_instance->out_to_scan_time)),
                    "minute" => date("i", strtotime($shift_setting_instance->out_to_scan_time))
                ));

            $cron_instance->update_cron($cron_type_label,1);
        }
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

                //save Shift
                $this->assistant->crud->creator("shifts",$this->assistant->crud->prepare_insert_data($this->model,$this));
                $this->id = $this->assistant->crud->last_insert_id();
                $this->save_shift_data();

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

                //update Shift
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("shifts",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array('time')),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));
                (new ShiftSetting($this->assistant->crud->connection))->clear_shift_settings($this->id);
                $this->save_shift_data();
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
            'in_time'                  => 'array',
            'in_time.*'                  => 'required',
            'in_from_scan_time'                  => 'array',
            'in_from_scan_time.*'                  => 'required',
            'in_to_scan_time'                  => 'array',
            'in_to_scan_time.*'                  => 'required',
            'in_late'                  => 'array',
            'in_late.*'                  => 'required',
            
            'out_time'                  => 'array',
            'out_time.*'                  => 'required',
            'out_from_scan_time'                  => 'array',
            'out_from_scan_time.*'                  => 'required',
            'out_to_scan_time'                  => 'array',
            'out_to_scan_time.*'                  => 'required',
            'out_early'                  => 'array',
            'out_early.*'                  => 'required',
            
            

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

        $this->active = 1;
        $this->with_next_day = 0;
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->with_next_day = $_REQUEST['with_next_day'] ?? $this->with_next_day;
        $this->time = $this->assistant->time->current_time_stamp();

        return true;
    }
    public function delete($id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("shifts","where id = :id",array(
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