<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/20/2021
 * Time: 2:07 PM
 */

class PayrollDashboard
{
    public $assistant;

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
    }
    public function get_report(){
        $debugger = new Debugger();

        $debugger->data['admin'] = array();
        $debugger->data['uncategorized_card'] = array();
        $debugger->data['notice'] = 0;
        $debugger->data['pending_application'] = 0;
        try{
//            (new AbsentReGenerate())->duplicate_absent_remove();

            $current_date = date("Y-m-d");
            $institute_id = $_REQUEST['institute_id'] ?? '';

            $settings = new Setting($this->assistant->crud->connection);
            $settings->update_property();
            if ($settings->dashboard_only_logged_branch){
                $institute_id = $this->assistant->client->logged_branch_id();
            }


            $area_ids = array();
            $institute_ids = array();
            if (!$institute_id){
//                $debugger->data[] = (new Institute($this->assistant->crud->connection))->get_dashboard_card()->data;
//                if ($this->assistant->client->logged_user_type() == "monitoring_authority"){
//                    $area_ids = (new AuthorityUserArea($this->assistant->crud->connection))->monitoring_area_ids_under_me($this->assistant->client->logged_user_id());
//                }

            }
            else{
                $institute_ids[] = $institute_id;
            }

//            $debugger->data['pending_application'] = (new Application($this->assistant->crud->connection))->get_list(array(
//                "institute_id" => $institute_ids,
//                "type_option_id" => '',
//                "pending_count" => true,
//            ),0,0,true)->data;


            $teacher_card_data = (new Admin($this->assistant->crud->connection))->get_dashboard_card(array(
                "institute_ids" => $institute_ids,
                "area_ids" => $area_ids
            ))->data;


            $debugger->data['uncategorized_card'][] = $teacher_card_data;

            $attendance_instance = new Attendance($this->assistant->crud->connection);
            $total_teacher = $teacher_card_data['total'] ?? 0;

            $attendance_cards = array(
                "present" => "Present",
                "absent" => "Absent",
                "late" => "Late",
//                "early" => "Early",
//                "late_and_early" => "Late & Early",
//                "leave" => "Leave",
//                "holiday" => "Holiday",
//                "training" => "Training",
            );
            foreach ($attendance_cards as $column => $name){
                $debugger->data['admin'][] = (new DashboardCardMeta($name,array(),$total_teacher,"peity_orders","attendance-report/admin/$institute_id//".$column,
                    $attendance_instance->get_attendance_count_data(array(
                        "event_type" => $column,
                        "start_date" => $current_date,
                        "end_date" => $current_date,
                        "institute_id" => $institute_id,
                        "area_ids" => $area_ids,
                        "user_type" => 'admin',
                        "without_auto_generated" => $column == 'present_time',

                    ))
                ))->get_meta();

            }
            $debugger->status = 1;
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }
}