<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/2/2021
 * Time: 2:24 PM
 */

class ImportPayrollEmployee
{
    public $assistant;

    public $file = "";
    public $users = array();
    public $mobile_numbers = array();
    public $member_ids = array();

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
    }

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'file' => 'required|uploaded_file:0,100M,xlsx'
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
        $this->file = $_FILES['file']['tmp_name'];
        return true;
    }

    public function file_parse(){
        $xlsx = SimpleXLSX::parse($this->file);
        if ($xlsx){
            $rows = $xlsx->rows();

            // first row as columns names
            $first_row = $rows[0];
            $columns = array_flip($first_row);

            // delete first row
            unset($rows[0]);

            foreach ($rows as $index => $row){
                $this->users[] = array(
                    "name" => $row[$columns['Name']],
                    "member_id" => $row[$columns['Employee ID']],
                    "mobile" => $row[$columns['Mobile']],
                    "designation" => $row[$columns['Designation']],
                    "division" => $row[$columns['Division']],
                    "district" => $row[$columns['District']],
                    "branch_id" => $row[$columns['Branch ID']],
                    "shift" => $row[$columns['Shift']],
                    "device_user_id" => $row[$columns['Device user id']],
                );

            }

        }

    }

    public function data_set(){
        $debugger = new Debugger();
        $tag_instance = new Tag($this->assistant->crud->connection);
        $division_instance = new Division($this->assistant->crud->connection);
        $district_instance = new District($this->assistant->crud->connection);
        $branch_instance = new Branch($this->assistant->crud->connection);
        $shift_instance = new Shift($this->assistant->crud->connection);

        if (!(new LastUpdate($this->assistant->crud->connection))->get_value("bd_geo_code","import")) {
            $debugger->add_message('Please import geo location data first');
        }

        foreach ($this->users as $index => $user_data){

            $this->mobile_numbers[] = substr($user_data['mobile'],-10);
            $this->member_ids[] = $user_data['member_id'];

            $not_found_fields = array();

            $tag_instance->update_properties_by_tag($user_data['designation'],"designation");
            if ($tag_instance->assigned){
                $user_data['designation'] = $tag_instance->id;
            }
            else{
                $not_found_fields[] = "designation (".$user_data['designation'].")";
            }

            $division_name = $user_data['division'];
            $district_name = $user_data['district'];


            $division_instance->update_properties_by_name($user_data['division']);
            if ($division_instance->assigned){
                $user_data['division'] = $division_instance->id;
            }
            else{
                $not_found_fields[] = "division (".$user_data['division'].")";
            }

            $district_instance->update_properties_by_name($user_data['district'],$user_data['division']);
            if ($district_instance->assigned){
                $user_data['district'] = $district_instance->id;
            }
            else{
                $not_found_fields[] = "district (".$user_data['district'].")";
            }

            $branch_instance->update_basic_properties_by_code($user_data['branch_id'],$user_data['division'],$user_data['district']);
            if ($branch_instance->assigned){
                $user_data['branch_id'] = $branch_instance->branch_id;
            }
            else{
                $not_found_fields[] = "branch (".$user_data['branch_id']." - ".$division_name." - ".$district_name.")";
            }

            $shift_instance->update_basic_properties_by_name($user_data['shift']);
            if ($shift_instance->assigned){
                $user_data['shift'] = $shift_instance->id;
            }
            else{
                $not_found_fields[] = "shift (".$user_data['shift'].")";
            }

            if ($not_found_fields){
                $debugger->add_message(($index + 1).' Row '.join(", ",$not_found_fields).' not found');
            }

            $this->users[$index] = $user_data;

        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;

    }

    public function mobile_number_validation(){
        $debugger = new Debugger();
        $profile_instance = new Profile($this->assistant->crud->connection);
        foreach ($this->mobile_numbers as $mobile_number){
            $profile_instance->mobile = $mobile_number;
            if ($profile_instance->is_mobile_exist()){
                $debugger->add_message($mobile_number." Phone Exist");
            }
        }
        

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }
        return $debugger;
    }

    public function member_id_validation(){
        $debugger = new Debugger();
        $profile_instance = new Profile($this->assistant->crud->connection);
        foreach ($this->member_ids as $member_id){
            $profile_instance->member_id = $member_id;
            if ($profile_instance->is_member_id_exist()){
                $debugger->add_message($member_id." Employee id Exist");
            }
        }
        

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }
        return $debugger;
    }
    

    public function save_users(){
        $debugger = new Debugger();
        $admin_instance = new Admin($this->assistant->crud->connection);
        $string_instance = new StringAction();

        foreach ($this->users as $index => $item){
            $_REQUEST['name'] = $item['name'];
            $_REQUEST['mobile'] = $item['mobile'];
            $_REQUEST['member_id'] = $item['member_id'];
            $_REQUEST['device_user_id'] = $item['device_user_id'];

            $_REQUEST['division'] = $item['division'];
            $_REQUEST['district'] = $item['district'];
            $_REQUEST['institute_id'] = $item['branch_id'];
            $_REQUEST['shift'] = $item['shift'];
            $_REQUEST['designation'] = $item['designation'];
            $_REQUEST['menu_ids'] = array(282);
            $_REQUEST['permission_branches'] = array($item['branch_id']);

            $_REQUEST['password'] = $string_instance->password_generator();
            $_REQUEST['maximum_device_allow'] = 100;
            $_REQUEST['active'] = 1;


            $admin_add = $admin_instance->add();
            if (!$admin_add->status){
                $debugger->add_message('<span class="uk-text-bold">Issue found row number is '.($index + 2)).'</span>';
                $debugger->merge_issues_from_other($admin_add);
            }

        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }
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

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }
            $this->file_parse();
            $data_set = $this->data_set();
            if (!$data_set->status){
                $debugger_instance->merge_issues_from_other($data_set);
            }
            $mobile_validation = $this->mobile_number_validation();
            if (!$mobile_validation->status){
                $debugger_instance->merge_issues_from_other($mobile_validation);

            }

            $member_id_validation = $this->member_id_validation();
            if (!$mobile_validation->status){
                $debugger_instance->merge_issues_from_other($member_id_validation);

            }

            if (!$this->users){
                $debugger_instance->add_message("Empty sheet");
            }
            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }


            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                $save = $this->save_users();
                if (!$save->status){
                    $debugger_instance->merge_issues_from_other($save);
                }
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->add_message('import done');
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
}