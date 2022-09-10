<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/1/2021
 * Time: 10:43 AM
 */

class PosSaleOrder
{
    public $assistant;

    public $date = "";
    public $receiver_id = "";
    public $document_id = "";
    public $items = array();

    public function __construct($connection = null)
    {

        $this->assistant = new CommonAssistant($connection);
    }

    public function form_data_validator($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            //// sale items
            'branch_item_id' => 'array|required',
            "branch_item_id.*" => "required",
            "rate" => "array",
            "rate.*" => "required|numeric|positive_number",
            "quantity" => "array",
            "quantity.*" => "required|numeric|positive_number",

            "item_unit" => "array",
            "item_unit.*" => "required",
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
        $this->date = $_REQUEST['date'] ?? $this->date;
        $this->receiver_id = $_REQUEST['receiver_id'] ?? $this->receiver_id;

        return true;
    }

    public function add_sale(){
        $_REQUEST['note'] = 'From pos sale order';
        $_REQUEST['issue_date'] = date("Y-m-d");
        $sale_instance = new SaleOrder($this->assistant->crud->connection);

        $result = $sale_instance->add();
        $this->document_id = $sale_instance->document_id;
        $this->items = $sale_instance->items;
        return $result;
    }


    public function add(){
        $debugger = new Debugger();

        try{
            $validation = $this->form_data_validator();
            if (!$validation->status){
                $debugger->merge_issues_from_other($validation);
            }
            else{
                $this->form_data_collection();

                new MysqlTransaction(function ($transaction) use(&$debugger){

                    $sale = $this->add_sale();
                    if ($sale->status){
                        $debugger->data = $sale->data;
                    }
                    else{
                        $debugger->merge_issues_from_other($sale);
                    }

                    if (!$debugger->issue_found()){
                        $debugger->status = 1;
                        $transaction->status = 1;
                        $debugger->add_message('Order done');
                    }

                },function ($transaction) use(&$debugger){
                    $debugger->add_error($transaction->error);
                },$this->assistant->crud->connection);

            }
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }


        return $debugger;
    }

    public function get_print_data($document_id){
        $debugger = new Debugger();

        $debugger->data['order_info'] = (new SaleOrder($this->assistant->crud->connection))->get_sale_order_document($document_id);

        $debugger->data['branch_info'] = (new Distributor($this->assistant->crud->connection))->get_distributor_as_branch($debugger->data['order_info']['branch_id']);

        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_property();
        $settings->update_pos_print_view_property();
        $settings->update_item_additional_fields_property();
        $debugger->data['settings'] = $settings->get_all_setting();
        $debugger->data['server'] = (new Server())->site_protocol()."://".$this->assistant->client->main_domain();
        $debugger->data['sale_order_print'] = 1;

        $user_settings = new SettingsByProfile($this->assistant->crud->connection);
        $user_settings->update_property();

        $debugger->data['user_settings'] = $user_settings->settings_by_controller()->data;
        $debugger->status = 1;

        return $debugger;
    }


}