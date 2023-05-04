<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/1/2021
 * Time: 10:43 AM
 */

class DropShipping
{
    public $assistant;

    public $receiver_id = "";
    public $document_id = "";
    public $sale_document_id = "";
    public $items = array();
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
            'document_id' => 'required',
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
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        return true;
    }

    public function add_sale(){

        $sale_instance = new Sale($this->assistant->crud->connection);

        $purchase_instance = new Purchase($this->assistant->crud->connection);
        $purchase_instance->update_properties($this->document_id);
        $_REQUEST['sale_person'] = $this->assistant->client->logged_user_id();
        $_REQUEST['receiver_id'] = $purchase_instance->customer_id;
        $_REQUEST['drop_shipping_purchase_id'] = $this->document_id;

        $result = $sale_instance->add();
        $this->sale_document_id = $sale_instance->document_id;
        $this->items = $sale_instance->items;

        $purchase_instance->update_drop_shipping_sale_id($this->document_id,$sale_instance->document_id);


        return $result;
    }

    public function add_delivery(){
        $_REQUEST['cogs_document_id'] = $this->document_id;
        if ($this->settings->purchase_stock_reconciliation){
            $receive_documents = (new PurchaseReceive($this->assistant->crud->connection))->get_receive_basic_records($this->document_id);
            $receive_document_ids = array();
            foreach ($receive_documents as $document){
                $receive_document_ids[] = $document['document_id'];
            }

            $_REQUEST['cogs_document_id'] = join(",",$receive_document_ids);
            if (!$receive_document_ids){
                throw new Exception("Purchase receive not found");
            }
        }

        $_REQUEST['document_id'] = $this->sale_document_id;
        $logged_branch_id = $this->assistant->client->logged_branch_id();
        $sale_items = (new SaleItem($this->assistant->crud->connection))->get_copy_sale_items($this->sale_document_id);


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

                        $delivery = $this->add_delivery();
                        if (!$delivery->status){
                            $debugger->merge_issues_from_other($delivery);
                        }
                        else{
                            $debugger->add_property('stock_updates',$delivery->stock_updates);
                        }
                    }
                    else{
                        $debugger->merge_issues_from_other($sale);
                    }

                    if (!$debugger->issue_found()){
                        $debugger->status = 1;
                        $transaction->status = 1;
                        $debugger->add_message('Drop shipping done');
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