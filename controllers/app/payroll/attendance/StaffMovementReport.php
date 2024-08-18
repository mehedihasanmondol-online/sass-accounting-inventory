<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/2/2021
 * Time: 12:11 PM
 */

use Dompdf\Dompdf;
class StaffMovementReport
{
    public $assistant;

    public $start_date = "";
    public $end_date = "";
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
            'start_date' => 'required|date',
            'end_date' => 'required|date',
//            'report_type' => 'required',
        ];
        $rules = array_merge($rules,$update_rules);

        $validation = $validation_instance->validate($rules,array(
            "report_type" => "Trip status required"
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
        $this->start_date = $_REQUEST['start_date'] ?? $this->start_date;
        $this->end_date = $_REQUEST['end_date'] ?? $this->end_date;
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

            if ($this->report_type){
                $report_info .= "<p>Trip status: ".$this->report_type;
                $report_info_array[] = "Trip status: ".$this->report_type;
            }

            if ($this->place){
                $report_info .= "<p>Place: ".$this->place;
                $report_info_array[] = "Place: ".$this->place;
            }
            if ($this->staff_type){
                $report_info .= "<p>Staff type: ".$this->staff_type;
                $report_info_array[] = "Staff type: ".$this->staff_type;
            }




//            $report_info .= "<p>Date: ".$this->assistant->time->text_date_time("M d,Y",$this->date." 00:00:00");
//            $report_info_array[] = "Date: ".$this->assistant->time->text_date_time("M d,Y",$this->date." 00:00:00");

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

            $columns = $this->assistant->crud->columns_by_model(new \App\StaffMovement\Model\StaffMovementReportView());
            $sql = "
            left join admins on admins.user_id = staff_movement.user_id 
            left join tags as designation_tag on designation_tag.id = admins.designation 
            left join profiles on profiles.user_id = admins.user_id 
            
            
            where staff_movement.institute_id = :institute_id 
            ";

            $sql_data = array(
                ":institute_id" => $this->branch_id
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
                $this->report_type = array(
                    "Complete" => "In",
                    "Incomplete" => "Out"
                )[$this->report_type];

                $sql .= " and staff_movement.status = :status";
                $sql_data[':status'] = $this->report_type;
            }


            if ($this->place){
                $sql .= " and staff_movement.place = :place";
                $sql_data[':place'] = $this->place;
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

            $sql .= "   
            and (start_date_time) >= :start_date
            and date(end_date_time) <= :end_date
            
            ";

            $sql_data[':start_date'] = $this->start_date;
            $sql_data[':end_date'] = $this->end_date;


            $sql .= " group by admins.id,date(staff_movement.start_date_time) ";

            $debugger->data = $this->assistant->crud->retriever("staff_movement",$columns,$sql,$sql_data,true);


            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['date_time_string'] = $this->assistant->time->text_date_time("",$item['start_date_time']);
                $debugger->data[$index]['end_date_time_string'] = "";
                $debugger->data[$index]['rest_date_string'] = "";
                if($item['rest_date'] != "0000-00-00"){
                    $debugger->data[$index]['rest_date_string'] = $this->assistant->time->text_date_time("j M, Y",$item['rest_date']);

                }
                
                $debugger->data[$index]['trip_status'] = array(
                    "In" => "Complete",
                    "Out" => "Incomplete"
                    )[$item['status']];
                    
                if($debugger->data[$index]['trip_status'] == "Complete"){
                    $debugger->data[$index]['end_date_time_string'] = $this->assistant->time->text_date_time("",$item['end_date_time']);
                        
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