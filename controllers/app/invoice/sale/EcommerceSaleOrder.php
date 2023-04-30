<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/1/2021
 * Time: 10:43 AM
 */

class EcommerceSaleOrder
{
    public $assistant;

    public $document_id = "";
    public $amount = "";
    public $items = array();
    public $auto_payment_transaction = false;

    public $without_login = 0;
    public $settings;

    public function __construct($connection = null)
    {

        $this->assistant = new CommonAssistant($connection);
        $this->settings = new Setting($connection);
        $this->settings->update_property();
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
            "bank_id" => "required",
            "courier" => "required",
            "area" => "required",
            "shipping_address" => "required",
        ];
        $this->auto_payment_transaction = $_REQUEST['auto_transaction_mode'] ?? false;
        if ($this->auto_payment_transaction){
            unset($rules['bank_id']);
        }

        if (!$this->settings->invoice_optional_inputs['ecommerce_courier']){
            unset($rules['courier']);
            unset($rules['area']);
        }

        $rules = array_merge($rules,$update_rules);

        $validation = $validation_instance->validate($rules,array(
            "bank_id" => "Payment method required"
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
        $_REQUEST['note'] = 'Ecommerce sale';
        $_REQUEST['issue_date'] = date("Y-m-d");
        $_REQUEST['receiver_id'] = $_REQUEST['receiver_id'] ?? $this->assistant->client->logged_user_id();

        $_REQUEST['auto_generate_warranty'] = true;
        return true;
    }

    public function add_sale(){

        $sale_instance = new Sale($this->assistant->crud->connection);
        $result = $sale_instance->add();
        $this->document_id = $sale_instance->document_id;
        $this->amount = $sale_instance->net_payable_amount;
        $this->items = $sale_instance->items;
        return $result;
    }

    public function add_payment(){
        $debugger = new Debugger();
        $debugger->status = 1;
        $bank_id = $_REQUEST['bank_id'] ?? 'cash_on_delivery';
        if ($bank_id != 'cash_on_delivery'){
            $_REQUEST['note'] = 'From ecommerce';
            $_REQUEST['document_id'] = $this->document_id;
            $_REQUEST['amount'] = $this->amount;
            $_REQUEST['bank_reconciliation'] = 1;
            $debugger = (new Payment($this->assistant->crud->connection))->add();
        }
        return $debugger;
    }

    public function update_user_name(){
        $name = $_REQUEST['name'] ?? '';
        if ($name){
            (new Profile($this->assistant->crud->connection))->change_user_name($name,$this->assistant->client->logged_user_id());
        }
    }

    public function customer_registration(){
        $debugger = new Debugger();

        $customer = new Customer($this->assistant->crud->connection);
        $user_id = $customer->get_user_id_by_mobile($_REQUEST['mobile']);
        if (!$user_id){
            $_REQUEST['address_line_1'] = $_REQUEST['shipping_address'];
            $registration = $customer->add();
            if ($registration->status){
                $_REQUEST['receiver_id'] = $customer->user_id;
                $this->assistant->client->set_logged_user($customer->user_id);
                $this->without_login = 1;
                $debugger->status = 1;
            }
        }
        else{
            $_REQUEST['receiver_id'] = $user_id;
            $this->assistant->client->set_logged_user($user_id);
            $this->without_login = 1;
            $debugger->status = 1;
        }


        return $debugger;
    }


    public function add(){
        $debugger = new Debugger();

        if ($this->settings->recaptcha['order']){
            try{
                if (!(new RecaptchaValidation())->check_validity()){
                    $debugger->add_message("Recaptcha not matched");
                    $debugger->add_property("recaptcha_regenerate",1);
                    return $debugger;
                }
            }catch (Exception $exception){
                $debugger->add_message($exception->getMessage());
                return $debugger;
            }
        }

        try{



            $validation = $this->form_data_validator();
            if (!$validation->status){
                $debugger->merge_issues_from_other($validation);
            }
            else{

                $this->form_data_collection();


                if (!$this->settings->ecommerce_order_login_restriction and !$this->assistant->client->logged_user_id()){
                    $registration = $this->customer_registration();
                    if (!$registration->status){
                        $debugger->merge_issues_from_other($registration);
                        return $debugger;
                    }
                }

                new MysqlTransaction(function ($transaction) use(&$debugger){

                    $this->update_user_name();
                    $sale = $this->add_sale();
                    if ($sale->status){
                        $debugger->data = $sale->data;
                        if (!$this->auto_payment_transaction){
                            $payment = $this->add_payment();
                        }

                    }
                    else{
                        $debugger->merge_issues_from_other($sale);
                    }

                    if ($this->without_login){
                        $this->assistant->client->unset_logged_user();
                    }

                    if (!$debugger->issue_found()){

                        $debugger->status = 1;
                        $debugger->add_property("without_login",$this->without_login);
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

}