<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/2/2021
 * Time: 12:11 PM
 */

use Dompdf\Dompdf;
class StaffMovementRegister
{
    public $assistant;

    public $date = "";
    public $receiver_id = "";
    public $designation_id = "";
    public $department_id = "";
    public $branch_id = "";
    public $device_sn = "";
    public $report_type = "";
    public $place = "";
    public $staff_type = "";
    public function __construct($connection = null)
    {

        $this->assistant = new CommonAssistant($connection);
    }

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'branch_id' => 'required',
//            'date' => 'required|date',
//            'report_type' => 'required',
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

        $this->receiver_id = $_REQUEST['receiver_id'] ?? $this->receiver_id;
        $this->date = $_REQUEST['date'] ?? $this->date;
        $this->designation_id = $_REQUEST['designation'] ?? $this->designation_id;
        $this->department_id = $_REQUEST['department'] ?? $this->department_id;
        $this->branch_id = $_REQUEST['branch_id'] ?? $this->branch_id;
        $this->report_type = $_REQUEST['report_type'] ?? $this->report_type;
        $this->place = $_REQUEST['place'] ?? $this->place;
        $this->staff_type = $_REQUEST['staff_type'] ?? $this->staff_type;
        return true;
    }

    public function get_report($export=false){
        $debugger = new Debugger();

        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger->merge_issues_from_other($validation_result);
                return $debugger;
            }

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

//            if ($this->date > date("Y-m-d")){
//                $debugger->add_message("Date allow upto Today (".date("d-m-Y").")");
//                return $debugger;
//            }

            $string_instance = new StringAction();
            $setting_instance = new Setting($this->assistant->crud->connection);
            $setting_instance->update_property();
            $company_name = $setting_instance->company_name;
            $report_info = "<h4>$company_name</h4>";
            $report_info_array = array($company_name);
            if ($this->branch_id){
                $branch_instance = new Branch($this->assistant->crud->connection);
                $branch_instance->update_properties($this->branch_id);
                $report_info .= "<p>".$string_instance->readable_text($branch_instance->type).": ".$branch_instance->name;
                $report_info_array[] = $string_instance->readable_text($branch_instance->type).": ".$branch_instance->name;
            }
            else{
                $report_info .= "<p>Branch: All";
                $report_info_array[] = "Branch: All";
            }
            $profile = new Profile($this->assistant->crud->connection);
            if ($this->receiver_id){
                $profile->update_properties($this->receiver_id);

                $report_info .= "<p>Admin: ".$profile->name;
                $report_info_array[] = "Admin: ".$profile->name;
            }
            if ($this->place){
                $report_info .= "<p>Place: ".$this->place;
                $report_info_array[] = "Place: ".$this->place;
            }
            if ($this->staff_type){
                $report_info .= "<p>Staff type: ".$this->staff_type;
                $report_info_array[] = "Staff type: ".$this->staff_type;
            }



            $report_info .= "<p>Date: ".$this->assistant->time->text_date_time("M d,Y",$this->date." 00:00:00");
            $report_info_array[] = "Date: ".$this->assistant->time->text_date_time("M d,Y",$this->date." 00:00:00");

            $tag_ids = array($this->designation_id,$this->department_id);
            $tags = (new Tag($this->assistant->crud->connection))->get_list_by_tag_ids($tag_ids);
            foreach ($tags as $tag_info){
                $report_info .= "<p>".$string_instance->readable_text($tag_info['type']).": ".$tag_info['tag'];
                $report_info_array[] = "<p>".$string_instance->readable_text($tag_info['type']).": ".$tag_info['tag'];
            }

            $debugger->add_property('report_info',$report_info);

            $footer_text = "";
            $profile_instance = new Profile($this->assistant->crud->connection);
            $profile_instance->update_properties($this->assistant->client->logged_user_id());
            if ($this->assistant->client->logged_user_id()){
                $footer_text .= "Generated by ".$profile_instance->name;
            }
            else{
                $footer_text .= "Generated by system ";
            }

            $footer_text .= " - on ".date("M d,Y H:i:s A");
            $debugger->add_property('print_time',$footer_text);
//            $debugger->add_property('date_range_string',$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00"));

            $current_time = date("h:i A");
            $current_date = date("Y-m-d");


            $columns = $this->assistant->crud->columns_by_model(new \App\StaffMovement\Model\StaffMovementRegisterView());
            $sql = "
            left join tags as designation_tag on designation_tag.id = admins.designation 
            left join profiles on profiles.user_id = admins.user_id 
            left join user_institutes on user_institutes.user_id = admins.user_id 
            
             left join staff_movement on 
                staff_movement.user_id = admins.user_id 
                and staff_movement.institute_id = user_institutes.institute_id 

                and :expect_date >= date(start_date_time) 
                and :expect_date <= date(end_date_time)
                
            where user_institutes.institute_id = :institute_id 
            and admins.active = :active
            ";

            $sql_data = array(
                ":institute_id" => $this->branch_id,
                ":expect_date" => $this->date ? $this->date : $current_date,
                ":active" => 1
            );

            if ($this->designation_id){
                $sql .= " and admins.designation = :designation";
                $sql_data[':designation'] = $this->designation_id;
            }
            if ($this->department_id == 'unknown'){
                $sql .= " and admins.department = :department_id";
                $sql_data[':department_id'] = 0;
            }
            elseif ($this->department_id){
                $sql .= " and admins.department = :department_id";
                $sql_data[':department_id'] = $this->department_id;
            }


            if ($this->report_type){
                $sql .= " and staff_movement.status = :status";
                $sql_data[':status'] = $this->report_type;
            }
            if ($this->place){
                $sql .= " and staff_movement.place = :place";
                $sql_data[':place'] = $this->place;
            }
            // if ($this->date and $this->report_type == "In"){
            //     $sql .= " and date(staff_movement.end_date_time) = :date";
            //     $sql_data[':date'] = $this->date;
            // }
            // elseif ($this->date and $this->report_type == "Out"){
            //     $sql .= " and date(staff_movement.start_date_time) = :date";
            //     $sql_data[':date'] = $this->date;
            // }

            if ($this->date){
                $sql .= " 
                    and :date >= date(start_date_time) 
                    and :date <= date(end_date_time)";

                $sql_data[':date'] = $this->date;
            }







            if ($this->receiver_id){
                $sql .= " and admins.user_id = :user_id";
                $sql_data[':user_id'] = $this->receiver_id;
            }

            if ($this->staff_type){
                if ($this->staff_type == 'Without permanent'){
                    $sql .= " and admins.staff_type != :without_permanent";
                    $sql_data[':without_permanent'] = "Permanent";
                }
                else{
                    $sql .= " and admins.staff_type = :staff_type";
                    $sql_data[':staff_type'] = $this->staff_type;
                }
            }



            $sql .= " group by admins.id ";


//            $this->assistant->print_line($sql);
//            $this->assistant->print_array($sql_data);

            $debugger->data = $this->assistant->crud->retriever("admins",$columns,$sql,$sql_data,true);

            

            $confirm_permission = (new ManualAttendanceRequest())->attendance_confirm_permission()->data;

            foreach ($debugger->data as $index => $item){
                if ($this->report_type == "Out"){
                    $item['date_time'] = $item['start_date_time'];
                }
                else{
                    $item['date_time'] = $item['end_date_time'];
                }

                if ($item['date_time'] != "0000-00-00 00:00:00" and !$item['date_time']){
                    $item['time'] = $this->assistant->time->text_date_time("H:i:s",$item['date_time']);
                }
                else{
                    $item['time'] = "00:00:00";
                }


                $item['time'] = $item['time'] ? $item['time'] : "00:00:00";
              
                $debugger->data[$index]['time_string'] = "";
                
                if ($item['time'] != "00:00:00"){
                    $debugger->data[$index]['time_string'] = date("h:i A", strtotime($item['time']));

                }

                

                $debugger->data[$index]['date'] = $this->date ? $this->date : $current_date;
                if ($item['status'] == "Out"){
                    $debugger->data[$index]['date'] = $this->assistant->time->text_date_time("Y-m-d",$item['start_date_time']);
                }
                elseif ($item['status'] == "In"){
                    $debugger->data[$index]['date'] = $this->assistant->time->text_date_time("Y-m-d",$item['end_date_time']);
                }

                $debugger->data[$index]['confirm_permission'] = $confirm_permission;

                if ($item['time'] == "00:00:00"){
                    $debugger->data[$index]['time_string'] = $current_time;
                }

                if ($item['rest_date'] and $item['rest_date'] == "0000-00-00"){
                    $debugger->data[$index]['rest_date'] = "";
                }


            }

            if (!$debugger->issue_found()){
                $debugger->status = 1;
            }

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }


        return $debugger;
    }

}