<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class LCShipmentTransfer
{
    public $assistant;

    public $shipment_id;
    public $branch_id;

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
    }

    public function is_transfer_assigned(){
        $lCShipment = new LCShipment($this->assistant->crud->connection);
        $lCShipment->update_properties($this->shipment_id,true);
        return $lCShipment->transfer;
    }

    public function transfer(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            if ($this->is_transfer_assigned()){
                $debugger_instance->add_message("LC Shipment already confirmed");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                $save_bill = $this->lCShipment_to_bill_save();
                if (!$save_bill->status){
                    $debugger_instance->merge_issues_from_other($save_bill);
                }

                //update lCShipment
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("lc_shipments",$sql,array(
                    "updates" => array(
                        "transfer" => 1,
                    ),
                    "condition_data" => array(
                        ":id" => $this->shipment_id
                    )
                ));

                $debugger_instance->data['shipment_id'] = $this->shipment_id;
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }

    public function lCShipment_to_bill_save(){
        $debugger_instance = new Debugger();
        try{
            $shipment_instance = new LCShipment($this->assistant->crud->connection);
            $shipment_instance->update_properties($this->shipment_id,true);
            $items = (new LCShipmentItem($this->assistant->crud->connection))->get_lc_shipment_items($this->shipment_id);
            if ($items){
                $_REQUEST['issue_date'] = $shipment_instance->issue_date;
                $_REQUEST['receiver_id'] = $shipment_instance->supplier_id;
                $_REQUEST['lc_number'] = $shipment_instance->name;
                $_REQUEST['lc'] = 1;
                $_REQUEST['exchange_rate'] = $shipment_instance->exchange_rate;
                $_REQUEST['exchange_currency'] = $shipment_instance->exchange_currency;
                $_REQUEST['lc_date'] = $_REQUEST['issue_date'];
                $_REQUEST['document_type'] = "bill";
                $_REQUEST['type_option'] = "purchase";

                $_REQUEST['branch_item_id'] = array();
                $_REQUEST['rate'] = array();
                $_REQUEST['quantity'] = array();
                $_REQUEST['item_unit'] = array();

                foreach ($items as $item){
                    $_REQUEST['branch_item_id'][] = $item['branch_item_id'];
                    $_REQUEST['rate'][] = $item['lc_price'];
                    $_REQUEST['quantity'][] = $this->assistant->number->amount($item['quantity']);
                    $_REQUEST['item_unit'][] = $this->assistant->number->amount($item['unit_id']);
                    $_REQUEST['shipment_item_row_id'][] = $item['id'];
                }


                $sale_draft = (new Purchase($this->assistant->crud->connection))->add();
                if (!$sale_draft->status){
                    $debugger_instance->merge_issues_from_other($sale_draft);
                }
                else{
                    (new Purchase($this->assistant->crud->connection))->update_drop_shipping_sale_id($sale_draft->data['document_id'],$shipment_instance->id);
                    $shipment_instance->update_fields($this->shipment_id,array(
                        "status_text" => "Running"
                    ));
                    $debugger_instance->status = 1;
                }
            }

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }



    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'shipment_id' => 'required',
        ];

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
        $this->shipment_id = $_REQUEST['shipment_id'] ?? $this->shipment_id;

        return true;
    }

}