<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/1/2021
 * Time: 10:43 AM
 */

class PosOrder
{
    public $assistant;

    public $date = "";
    public $note = "";
    public $bank_id = "";
    public $transaction_number = "";
    public $reconciliation_payment = "";
    public $receiver_id = "";
    public $document_id = "";
    public $amount = 0;
    public $items = array();

    public function __construct($connection = null)
    {

        $this->assistant = new CommonAssistant($connection);
    }

    public function form_data_validator($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'receiver_id' => 'required',
            'bank_id' => 'required',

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
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->bank_id = $_REQUEST['bank_id'] ?? $this->bank_id;
        $this->receiver_id = $_REQUEST['receiver_id'] ?? $this->receiver_id;
        $this->transaction_number = $_REQUEST['transaction_number'] ?? $this->transaction_number;
        $this->reconciliation_payment = 0;
        $this->reconciliation_payment = $_REQUEST['bank_reconciliation'] ?? $this->reconciliation_payment;

        $_REQUEST['auto_generate_warranty'] = true;


        return true;
    }

    public function add_sale(){
        $_REQUEST['note'] = 'From pos';
        $_REQUEST['issue_date'] = date("Y-m-d");
        $_REQUEST['sale_person'] = $this->assistant->client->logged_user_id();
        $sale_instance = new Sale($this->assistant->crud->connection);

        $result = $sale_instance->add();
        $this->document_id = $sale_instance->document_id;
        $this->amount = $sale_instance->net_payable_amount;
        $this->items = $sale_instance->items;
        return $result;
    }

    public function add_payment(){
        $_REQUEST['note'] = $this->note;
        $_REQUEST['document_id'] = $this->document_id;
        $_REQUEST['amount'] = $this->amount;
        return (new Payment($this->assistant->crud->connection))->add();

    }

    public function add_delivery(){
        $logged_branch_id = $this->assistant->client->logged_branch_id();
        $sale_items = (new SaleItem($this->assistant->crud->connection))->get_copy_sale_items($this->document_id);
        foreach ($sale_items as $item){
            $_REQUEST['id'][] = $item['id'];
            $_REQUEST[$item['id'].'_branch_item_id'] = $item['branch_item_id'];
            $_REQUEST[$item['id'].'_stock_out_center'][] = $logged_branch_id;
            $_REQUEST[$item['id'].'_stock_out_quantity'][] = $item['quantity'] + $item['bonus_quantity'];
            $_REQUEST[$item['id'].'_stock_out_select'] = true;
        }

        $delivery_instance = new SaleCustomization($this->assistant->crud->connection);
        return $delivery_instance->invoice_customization();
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
                        $debugger->add_property('company_balance',$sale->company_balance);

                        $payment = $this->add_payment();

                        if (!$payment->status){
                            $debugger->merge_issues_from_other($payment);
                        }
                        else{
                            $delivery = $this->add_delivery();
                            if (!$delivery->status){
                                $debugger->merge_issues_from_other($delivery);
                            }
                            else{
                                $debugger->add_property('stock_updates',$delivery->stock_updates);
                            }

                            $_REQUEST['value'] = $this->bank_id;
                            $_REQUEST['type'] = 'payment_method';

                            $setting_update = (new SettingsByProfile($this->assistant->crud->connection))->update_from_request(true);
                            if (!$setting_update->status){
                                $debugger->merge_issues_from_other($setting_update);
                            }
                        }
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

        $debugger->data['order_info'] = (new Sale($this->assistant->crud->connection))->get_sale_document($document_id);

        $branch_instance = new Branch();
        $branch_instance->update_properties($debugger->data['order_info']['branch_id']);
        $debugger->data['branch_info'] = $branch_instance->get_branch();

        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_property();
        $settings->update_pos_print_view_property();
        $settings->update_required_document_property();
        $settings->update_item_additional_fields_property();
        $settings->set_manufacture_item_additional_field();
        $debugger->data['settings'] = $settings->get_all_setting();
        $debugger->data['server'] = (new Server())->site_protocol()."://".$this->assistant->client->main_domain();

        $user_settings = new SettingsByProfile($this->assistant->crud->connection);
        $user_settings->update_property();

        $debugger->data['user_settings'] = $user_settings->settings_by_controller()->data;
        $debugger->status = 1;

        return $debugger;
    }


}