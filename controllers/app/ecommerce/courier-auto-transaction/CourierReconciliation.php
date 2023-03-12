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
    public $type = "";
    public $challan_document_ids = array();
    public $api_name = "";
    public $api_status = array(
        "delivered" => "delivered",
        "partial-delivered" => "partial-delivered",
        "returned" => "shopup-returned",
        "rejected" => "rejected",
    );

    public function __construct($connection = null)
    {

        $this->model = new App\Item\Model\Item();
        $this->assistant = new CommonAssistant($connection);
        ini_set('max_execution_time', 300);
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
        $this->type = $_REQUEST['type'] ?? $this->type;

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

            $array_instance = new ArrayAction();
            $setting_instance = new Setting($this->assistant->crud->connection);
            $setting_instance->update_property();
            $company_name = $setting_instance->company_name;
            $report_info = "<h4>$company_name</h4>";
            $report_info_array = array($company_name);

//            $report_info .= "<p>Date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");
//            $report_info_array[] = "Date range: ".$this->assistant->time->text_date_time("M d,Y",$this->start_date." 00:00:00")." to ".$this->assistant->time->text_date_time("M d,Y",$this->end_date." 00:00:00");

            $courier = new Courier($this->assistant->crud->connection);
            $courier->update_properties_by_api_id($this->api_id);

            $redex = new RedExCourier($this->assistant->crud->connection,$courier->token);

            $challan_item_instance = new DeliveryChallanItem($this->assistant->crud->connection);
            $debugger->data = (new DeliveryChallan($this->assistant->crud->connection))->get_challan_reconciliation_records($this->api_id);

            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
                $parcel_details = $redex->get_parcel_details($item['tracking_id']);
                $debugger->data[$index]['status'] = $parcel_details['status'];
//                $debugger->data[$index]['charge'] = $parcel_details['charge'];
                $debugger->data[$index]['charge'] = 80;
                $debugger->data[$index]['delivery_area'] = $parcel_details['delivery_area'];
                $debugger->data[$index]['cash_collection_amount'] = $parcel_details['cash_collection_amount'];
                $debugger->data[$index]['parcel_weight'] = $parcel_details['parcel_weight'];
                if (!strlen($array_instance->index_number_in_list(array_values($this->api_status),$debugger->data[$index]['status']))){
                    unset($debugger->data[$index]);
                }
                elseif($this->api_status[$this->type] != $debugger->data[$index]['status']){
                    unset($debugger->data[$index]);
                }
                else if ($this->type == "partial-delivered"){
                    $debugger->data[$index]['items'] = $challan_item_instance->get_delivery_challan_items($item['document_id']);

                }
            }
            $debugger->data = array_values($debugger->data);
            $debugger->add_property("api_id",$this->api_id);
            $debugger->add_property('report_info',$report_info);

            if (!$debugger->issue_found()){
                $debugger->status = 1;
            }

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }


        return $debugger;
    }

    public function save_reconciliation(){
        $debugger = new Debugger();

        try{
            $this->api_id = $_REQUEST['api_id'] ?? $this->api_id;
            $this->challan_document_ids = $_REQUEST['challan_document_ids'] ?? $this->challan_document_ids;
            $this->type = $_REQUEST['type'] ?? $this->type;
            if (!$this->api_id){
                $debugger->add_message("Api id missing");
            }
            if (!$this->challan_document_ids){
                $debugger->add_message("At least 1 document required");
            }
            if (!$this->type){
                $debugger->add_message("Reconciliation type required");
            }

            $this->api_name = (new CourierAutoTransaction($this->assistant->crud->connection))->APIs[$this->api_id];


            $challan_instance = new DeliveryChallan($this->assistant->crud->connection);
            $sale_invoice = new Sale($this->assistant->crud->connection);
            $receipt = new ReceiptPayment($this->assistant->crud->connection);
            $redex_wallet_account = (new AccountsMask($this->assistant->crud->connection))->get_mask_id_by_label("RedEx_wallet");

            if (!$debugger->issue_found()){
                foreach ($this->challan_document_ids as $document_id){

                    new MysqlTransaction(function ($transaction) use($challan_instance,$sale_invoice,$receipt,$redex_wallet_account,$document_id,&$debugger){
                        $this->assistant->crud->connection = $transaction->connection;
                        $challan_instance->assistant->crud->connection = $transaction->connection;
                        $sale_invoice->assistant->crud->connection = $transaction->connection;
                        $receipt->assistant->crud->connection = $transaction->connection;

                        $challan_instance->update_properties($document_id);
                        if ($challan_instance->assigned and !$challan_instance->courier_api_confirmation){

                            $courier_charge = $_REQUEST['charge'][$document_id];
                            $_REQUEST['note'] = "Paid by".$this->api_name." courier reconciliation";
                            $_REQUEST['bank_id'] = $redex_wallet_account;
                            // save invoice paid when reconciliation type is delivered
                            if ($this->type == "delivered"){
                                $_REQUEST['document_id'] = $challan_instance->document_id_of;

                                $sale_invoice->update_properties($challan_instance->document_id_of);
                                if ($sale_invoice->get_net_payable_amount() > 0){
                                    $_REQUEST['amount'] = $sale_invoice->get_net_payable_amount();
                                    $payment = (new Payment($this->assistant->crud->connection))->add();
                                    if (!$payment->status){
                                        $debugger->merge_issues_from_other($payment);
                                    }
                                }
                            }
                            elseif($this->type == "returned"){
                                $challan_instance->sale_document_info->update_properties($challan_instance->document_id_of);
                                $challan_items = (new DeliveryChallanItem($this->assistant->crud->connection))->get_delivery_challan_items($document_id);


                                $_REQUEST['rate'] = array();
                                $_REQUEST['branch_item_id'] = array();
                                $_REQUEST['challan_id'] = array();
                                $_REQUEST['quantity'] = array();
                                $_REQUEST['item_unit'] = array();

                                $_REQUEST['note'] = "Return by ".$this->api_name." courier  reconciliation";
                                $_REQUEST['receiver_id'] = $challan_instance->sale_document_info->receiver_id;
                                $_REQUEST['issue_date'] = date("Y-m-d");
                                $_REQUEST['policy_reduce'] = 0;


                                foreach ($challan_items as $challan_item){
                                    $_REQUEST['rate'][] = $challan_item['rate'];
                                    $_REQUEST['branch_item_id'][] = $challan_item['branch_item_id'];
                                    $_REQUEST['challan_id'][] = $document_id;
                                    $_REQUEST['quantity'][] = $challan_item['quantity'];
                                    $_REQUEST['item_unit'][] = $challan_item['unit_id'];

                                }

                                $sale_return = (new SaleReturn($this->assistant->crud->connection))->add();
                                if (!$sale_return->status){
                                    $debugger->merge_issues_from_other($sale_return);
                                }

                            }

                            /// receipt payment by courier bank account  for this challan charge
                            if (!$debugger->issue_found()){
                                /// delete challan when rejected because this challan and courier charge expense not need any more
                                if ($this->type == "rejected"){
                                    $delete = $challan_instance->delete($challan_instance->document_id);
                                    if (!$delete->status){
                                        $debugger->merge_issues_from_other($delete);
                                    }
                                    else{
                                        $delete = $receipt->delete($challan_instance->expense_document_id);
                                        if (!$delete->status){
                                            $debugger->merge_issues_from_other($delete);
                                        }
                                    }
                                }
                                else{

                                    $receipt->update_properties($challan_instance->expense_document_id);
                                    if ($receipt->assigned){

                                        /// when delivery charge is change by courier authority then delete initial created expense and create new expense
                                        if ($this->assistant->number->amount($receipt->net_payable_amount) != $courier_charge){
                                            $receipt->delete($challan_instance->expense_document_id);

                                            $courier_instance = new Courier($this->assistant->crud->connection);
                                            $courier_instance->update_properties_by_api_id($this->api_id);
                                            $challan_document_instance = new Document($this->assistant->crud->connection);
                                            $challan_document_instance->update_properties($document_id);
                                            $challan_instance->member_id = $challan_document_instance->member_id;
                                            $challan_instance->courier_access_token = $courier_instance->token;

                                            $create_expense = $challan_instance->create_courier_expense($courier_charge);
                                            if (!$create_expense->status){
                                                $debugger->merge_issues_from_other($create_expense);

                                            }
                                            else{
                                                $receipt->update_properties($create_expense->data);
                                                $challan_instance->expense_document_id = $create_expense->data;
                                            }




                                        }

                                        if (!$debugger->issue_found()) {
                                            $_REQUEST['amount'] = $receipt->get_net_payable_amount();
                                            $_REQUEST['document_id'] = $challan_instance->expense_document_id;
                                            if ($receipt->get_net_payable_amount() > 0) {
                                                $payment = (new Payment($this->assistant->crud->connection))->add();
                                                if (!$payment->status) {
                                                    $debugger->merge_issues_from_other($payment);
                                                }
                                            }
                                        }

                                    }
                                    else{
                                        $debugger->add_error("Courier expense receipt document not found");
                                    }
                                }

                            }


                            if(!$debugger->issue_found()){
                                $challan_instance->update_challan($challan_instance->document_id,array(
                                    "courier_api_confirmation" => 1
                                ));

                                $transaction->status = 1;
                            }


                        }

                        return true;
                    },function ($transaction) use(&$debugger){
                        $debugger->add_error($transaction->error);
                    });

                    if ($debugger->issue_found()){
                        break;
                    }


                }
            }
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }




        return $debugger;
    }
}