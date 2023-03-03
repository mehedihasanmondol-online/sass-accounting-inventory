<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/2/2021
 * Time: 9:44 AM
 */

class CourierReconciliation
{
    public $model;
    public $assistant;

    public $start_date = "";
    public $end_date = "";
    public $api_id = "";

    public function __construct($connection = null)
    {

        $this->model = new App\Item\Model\Item();
        $this->assistant = new CommonAssistant($connection);
    }

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
//            'start_date' => 'required|date',
//            'end_date' => 'required|date',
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

        $this->api_id = $_REQUEST['api_id'] ?? $this->api_id;
        $this->start_date = $_REQUEST['start_date'] ?? $this->start_date;
        $this->end_date = $_REQUEST['end_date'] ?? $this->end_date;

        return true;
    }

    public function get_report(){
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

//            $report_info .= "<p>Date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");
//            $report_info_array[] = "Date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");

            $courier = new Courier($this->assistant->crud->connection);
            $courier->update_properties_by_api_id($this->api_id);

            $redex = new RedExCourier($this->assistant->crud->connection);
            $redex->access_token = $courier->token;

            $debugger->data = (new DeliveryChallan($this->assistant->crud->connection))->get_challan_reconciliation_records($this->api_id);

            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
                $this->assistant->print_array($redex->get_parcel_details($item['tracking_id']));
//                $debugger->data[$index]['status'] = $redex->get_parcel_details($item['tracking_id'])['status'];
            }
            $debugger->add_property('report_info',$report_info);

            if (!$debugger->issue_found()){
                $debugger->status = 1;
            }

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }


        return $debugger;
    }
}