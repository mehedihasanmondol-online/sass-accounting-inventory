<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/2/2021
 * Time: 12:11 PM
 */

class SaleReport
{
    public $assistant;

    public $start_date = "";
    public $end_date = "";
    public $sale_person_id = "";
    public $doctor_id = "";
    public $institute_id = "";
    public $receiver_id = "";
    public $branch_id = "";
    public $item_id = "";
    public $date_type = "";
    public $category_id = "";
    public $group_id = "";
    public $size_id = "";
    public $inventory_type_id = "";
    public $brand_id = "";
    public $report_type = "";

    public function __construct($connection = null)
    {

        $this->assistant = new CommonAssistant($connection);
    }

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'start_date' => 'required|date',
            'end_date' => 'required|date',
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

        $this->sale_person_id = $_REQUEST['sales_person'] ?? $this->sale_person_id;
        $this->receiver_id = $_REQUEST['customer_id'] ?? $this->receiver_id;
        $this->start_date = $_REQUEST['start_date'] ?? $this->start_date;
        $this->end_date = $_REQUEST['end_date'] ?? $this->end_date;
        $this->branch_id = $_REQUEST['branch_id'] ?? $this->branch_id;
        $this->item_id = $_REQUEST['item_id'] ?? $this->item_id;
        $this->date_type = $_REQUEST['date_type'] ?? $this->date_type;
        $this->category_id = $_REQUEST['category_id'] ?? $this->category_id;
        $this->group_id = $_REQUEST['group_id'] ?? $this->group_id;
        $this->size_id = $_REQUEST['size'] ?? $this->size_id;
        $this->inventory_type_id = $_REQUEST['inventory_type'] ?? $this->inventory_type_id;
        $this->brand_id = $_REQUEST['brand'] ?? $this->brand_id;
        $this->doctor_id = $_REQUEST['doctor'] ?? $this->doctor_id;
        $this->institute_id = $_REQUEST['institute'] ?? $this->institute_id;
        $this->report_type = $_REQUEST['report_type'] ?? $this->report_type;

        if ($this->branch_id == 'all'){
            $this->branch_id = '';
        }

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

            $array_instance = new ArrayAction();
            $string_instance = new StringAction();
            $setting_instance = new Setting($this->assistant->crud->connection);
            $setting_instance->update_property();
            $setting_instance->update_item_additional_fields_property();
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

            $item_instance = new Item($this->assistant->crud->connection);
            if ($this->item_id){
                $item_instance->update_properties($this->item_id);

                $report_info .= "<p>Item: ".$item_instance->name;
                $report_info_array[] = "Item: ".$item_instance->name;
            }
            
            $profile = new Profile($this->assistant->crud->connection);
            if ($this->receiver_id){
                $profile->update_properties($this->receiver_id);

                $report_info .= "<p>Customer: ".$profile->name;
                $report_info_array[] = "Customer: ".$profile->name;
            }

            if ($this->sale_person_id){
                $profile->update_properties($this->sale_person_id);

                $report_info .= "<p>Sale reference: ".$profile->name;
                $report_info_array[] = "Sale reference: ".$profile->name;
            }
            if ($this->doctor_id){
                $profile->update_properties($this->doctor_id);

                $report_info .= "<p>Doctor: ".$profile->name;
                $report_info_array[] = "Doctor: ".$profile->name;
            }
            if ($this->report_type){
                $report_info .= "<p>Report type: ".(new StringAction())->readable_text($this->report_type);
                $report_info_array[] = "report_type: ".(new StringAction())->readable_text($this->report_type);
            }


            $report_info .= "<p>Date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");
            $report_info_array[] = "Date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");

            $tag_ids = array($this->group_id,$this->category_id,$this->inventory_type_id,$this->size_id,$this->institute_id);
            $tags = (new Tag($this->assistant->crud->connection))->get_list_by_tag_ids($tag_ids);
            foreach ($tags as $tag_info){
                $report_info .= "<p>".$string_instance->readable_text($tag_info['type']).": ".$tag_info['tag'];
                $report_info_array[] = "<p>".$string_instance->readable_text($tag_info['type']).": ".$tag_info['tag'];
            }

            $debugger->add_property('report_info',$report_info);

            $footer_text = "";
            $profile_instance = new Profile($this->assistant->crud->connection);
            $profile_instance->update_properties($this->assistant->client->logged_user_id());
            $footer_text .= "Generated by ".$profile_instance->name;
            $footer_text .= " - on ".date("M d,Y H:i:s A");
            $debugger->add_property('print_time',$footer_text);
            $debugger->add_property('date_range_string',$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00"));



            $sale_data = (new SaleItem($this->assistant->crud->connection))->get_sale_report_data(array(
                "branch_id" => $this->branch_id,
                "item_id" => $this->item_id,
                "sale_person_id" => $this->sale_person_id,
                "receiver_id" => $this->receiver_id,
                "start_date" => $this->start_date,
                "end_date" => $this->end_date,
                "date_type" => $this->date_type,
                "group_id" => $this->group_id,
                "category_id" => $this->category_id,
                "size_id" => $this->size_id,
                "inventory_type_id" => $this->inventory_type_id,
                "brand_id" => $this->brand_id,
                "doctor" => $this->doctor_id,
                "institute" => $this->institute_id,
                "report_type" => $this->report_type,
            ));



            $debugger->data = $sale_data->data;

            $document_ids = array();
            foreach ($debugger->data as $item){
                $document_ids[] = $item['document_id'];
            }


            $change_out_data = (new SaleChangeOutItem($this->assistant->crud->connection))->get_change_out_report_data(array(
//                "branch_id" => $this->branch_id,
//                "item_id" => $this->item_id,
//                "sale_person_id" => $this->sale_person_id,
//                "receiver_id" => $this->receiver_id,
//                "start_date" => $this->start_date,
//                "end_date" => $this->end_date,
                "document_ids" => $document_ids
            ));


            $debugger->add_property('change_out_data',$change_out_data->data);


            $debugger->add_property('invoice_total',$sale_data->invoice_total + $change_out_data->change_out_total);
            $debugger->add_property('cogs_total',$sale_data->cogs_total + $change_out_data->cogs_total);
            $debugger->add_property('gross_profit_total',$sale_data->gross_profit_total + $change_out_data->gross_profit_total);

            if ($export){
                $excel_rows = array();
                if ($debugger->data){
                    $excel_file_instance = new ExcelFile($this->assistant->crud->connection);
                    $excel_rows[] = array("simple_row" => "Sale report");
                    $excel_rows[] = array("general_row" => array(
                        "Date range",$debugger->date_range_string
                    ));


                    $excel_rows[] = array("simple_row" => "");

                    foreach ($report_info_array as $line){
                        $excel_rows[] = array("simple_row" => $line);
                    }
                    $excel_rows[] = $debugger->data;

//                    if ($change_out_total){
//                        $excel_rows[] = array("simple_row" => "Change out");
//                        $excel_rows[] = $change_out_data->data;
//
//                    }




                    try{
                        $result = $excel_file_instance->excel_file_maker_by_group($excel_rows,"Sale report");
                        if ($result->status){
                            $debugger = $result;

                        }

                    }catch (Exception $exception){
                        $debugger->add_error($exception->getMessage());
                    }
                }
                else{
                    $debugger->add_message("Data not found");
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