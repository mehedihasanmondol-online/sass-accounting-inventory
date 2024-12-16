<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/8/2021
 * Time: 8:47 AM
 */

class StockReport
{
    public $model;
    public $assistant;

    public $branch_id = '';
    public $item_id = '';
    public $brand = '';
    public $group = '';
    public $category = '';
    public $inventory_type = '';
    public $alert_type = '';
    public $size = '';
    public $active_status = 1;
    public $stock_sort_order = "";
    public $rate_sort_order = "";
    public $amount_type = "";
    public $report_type = "";
    public $batch_type = "all";
    public $start_date = "";
    public $end_date = "";

    public function __construct($connection = null)
    {

        $this->model = new App\Item\Model\Item();
        $this->assistant = new CommonAssistant($connection);
    }

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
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

        $this->branch_id = $_REQUEST['branch_id'] ?? $this->branch_id;
        $this->item_id = $_REQUEST['item_id'] ?? $this->item_id;
        $this->brand = $_REQUEST['brand'] ?? $this->brand;
        $this->group = $_REQUEST['group'] ?? $this->group;
        $this->category = $_REQUEST['category'] ?? $this->category;
        $this->size = $_REQUEST['size'] ?? $this->size;
        $this->inventory_type = $_REQUEST['inventory_type'] ?? $this->inventory_type;
        $this->alert_type = $_REQUEST['alert_type'] ?? $this->alert_type;
        $this->active_status = $_REQUEST['active_status'] ?? $this->active_status;
        $this->stock_sort_order = $_REQUEST['stock_sort_order'] ?? $this->stock_sort_order;
        $this->rate_sort_order = $_REQUEST['rate_sort_order'] ?? $this->rate_sort_order;
        $this->amount_type = $_REQUEST['amount_type'] ?? $this->amount_type;
        $this->batch_type = $_REQUEST['batch_type'] ?? $this->batch_type;
        $this->start_date = $_REQUEST['start_date'] ?? $this->start_date;
        $this->end_date = $_REQUEST['end_date'] ?? $this->end_date;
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


            $tag_ids = array($this->group,$this->brand,$this->category,$this->inventory_type,$this->size);
            $tags = (new Tag($this->assistant->crud->connection))->get_list_by_tag_ids($tag_ids);
            foreach ($tags as $tag_info){
                $report_info .= "<p>".$string_instance->readable_text($tag_info['type']).": ".$tag_info['tag'];
                $report_info_array[] = "<p>".$string_instance->readable_text($tag_info['type']).": ".$tag_info['tag'];
            }

            $report_info .= "<p>Amount type: ".$string_instance->readable_text($this->amount_type);
            $report_info_array[] = "Amount type: ".$string_instance->readable_text($this->amount_type);

//            $report_info .= "<p>Report type: ".$this->report_type;
//            $report_info_array[] = "Report type: ".$this->report_type;


            $status_name = "";
            if ($this->active_status == 1){
                $status_name = "Active";
            }
            elseif ($this->active_status == 0){
                $status_name = "Inactive";
            }
            elseif ($this->active_status == 2){
                $status_name = "All";
            }


            $report_info .= "<p>Status: ".$string_instance->readable_text($status_name);
            $report_info_array[] = "Status: ".$string_instance->readable_text($status_name);

            $report_info .= "<p>Batch type: ".$string_instance->readable_text($this->batch_type);
            $report_info_array[] = "Batch type: ".$string_instance->readable_text($this->batch_type);


            $item_instance = new Item($this->assistant->crud->connection);
            if ($this->item_id){
                $item_instance->update_properties($this->item_id);

                $report_info .= "<p>Item: ".$item_instance->name;
                $report_info_array[] = "Item: ".$item_instance->name;
            }

            if ($this->start_date){
                $report_info .= "<p>Expire date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");
                $report_info_array[] = "Expire date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");

            }


            $debugger->add_property('report_info',$report_info);

            $footer_text = "";
            $profile_instance = new Profile($this->assistant->crud->connection);
            $profile_instance->update_properties($this->assistant->client->logged_user_id());
            $footer_text .= "Generated by ".$profile_instance->name;
            $footer_text .= " - on ".date("M d,Y H:i:s A");
            $debugger->add_property('print_time',$footer_text);


            $debugger->data = $item_instance->items_with_stock_value(array(
                "item_ids" => $this->item_id ? array($this->item_id) : array(),
                "branch_id" => $this->branch_id,
                "category" => $this->category,
                "group" => $this->group,
                "brand" => $this->brand,
                "size" => $this->size,
                "inventory_type" => $this->inventory_type,
                "active_status" => $this->active_status,
                "stock_sort_order" => $this->stock_sort_order,
                "alert_type" => $this->alert_type,
                "amount_type" => $this->amount_type,
                "batch_type" => $this->batch_type,
                "start_date" => $this->start_date,
                "end_date" => $this->end_date,
                "report_type" => $this->report_type,
            ))->data;
            $total_stock_value = 0;

            foreach ($debugger->data as $index => $item){
                $total_stock_value += $item['total_stock_value'];
                $debugger->data[$index]['unit_price'] = $this->assistant->number->amount($this->assistant->number->is_divisional($item['total_stock_value'],$item['total_stock']) ? $item['total_stock_value'] / $item['total_stock'] : 0);
            }
            $debugger->add_property('total_stock_value',$total_stock_value);
            $debugger->add_property('report_type',$this->report_type);

            if ($this->stock_sort_order){
                $sort_flag = SORT_ASC;
                if ($this->stock_sort_order == "desc"){
                    $sort_flag = SORT_DESC;
                }

                array_multisort(array_column($debugger->data, 'total_stock'), $sort_flag, $debugger->data);

            }

            if ($this->rate_sort_order){
                $sort_flag = SORT_ASC;
                if ($this->rate_sort_order == "desc"){
                    $sort_flag = SORT_DESC;
                }

                array_multisort(array_column($debugger->data, 'unit_price'), $sort_flag, $debugger->data);

            }


            if ($export){
                $excel_rows = array();
                if ($debugger->data){
                    $excel_file_instance = new ExcelFile($this->assistant->crud->connection);
                    $excel_rows[] = array("simple_row" => "Stock report");
                    foreach ($report_info_array as $line){
                        $excel_rows[] = array("simple_row" => $line);
                    }
                    $excel_rows[] = $debugger->data;

                    try{
                        $result = $excel_file_instance->excel_file_maker_by_group($excel_rows,"stock report");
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