<?php
/**
 * Created by PhpStorm.
 * User: mhnoy
 * Date: 12/7/2022
 * Time: 6:16 AM
 */

class OnlineReceiptCollection
{
    public $assistant;

    public $receiver_id = "";
    public $referrer_user_id = "";
    public $response_url = "";
    public $amount = "";
    public $document_id = "";
    public $auto_transaction_mode = "";
    public $package_type = "invoice";

    public function __construct($connection = null)
    {

        $this->assistant = new CommonAssistant($connection);
    }

    public function form_data_validator(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
//            'referrer_user_id' => 'required',
            'receiver_id' => 'required',
            'response_url' => 'required',
            'amount' => 'required|positive_number|numeric',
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
        $this->response_url = $_REQUEST['response_url'] ?? $this->response_url;
        $this->amount = $_REQUEST['amount'] ?? $this->amount;
        $this->referrer_user_id = $_REQUEST['referrer_user_id'] ?? $this->referrer_user_id;
        $this->auto_transaction_mode = $_REQUEST['auto_transaction_mode'] ?? $this->auto_transaction_mode;

        $default_branch = (new Branch($this->assistant->crud->connection))->default_branch((new Branch($this->assistant->crud->connection))->online_payment_branch_name);
        $this->assistant->client->set_logged_branch($default_branch['branch_id'] ?? '');

        $this->package_type = $_REQUEST['package_type'] ?? $this->package_type;


        return true;
    }

    public function add_receipt(){
        $_REQUEST['issue_date'] = date("Y-m-d");
        $_REQUEST['account_id'] = array(152847);
        if ($this->package_type == "sms"){
            $_REQUEST['account_id'] = array(152849);
        }
        $_REQUEST['amount'] = array($this->amount);

        $receipt_instance = new ReceiptCollectionFromRecharge($this->assistant->crud->connection);
        $result = $receipt_instance->add();
        $this->document_id = $receipt_instance->document_id;

        return $result;
    }

    public function add_commission_receipt(){
        $result = new Debugger();
        $referrer_instance = new Referrer($this->assistant->crud->connection);
        $referrer_instance->update_properties($this->referrer_user_id);
        if ($referrer_instance->commission and $referrer_instance->commission_expire_date >= date("Y-m-d")){
            $_REQUEST['reference_profile_id'] = $_REQUEST['receiver_id'];
            $_REQUEST['receiver_id'] = $this->referrer_user_id;

            $_REQUEST['account_id'] = array(152848);;
            $_REQUEST['amount'] = array(floor(($this->amount * $referrer_instance->commission ) / 100));

            $receipt_instance = new ReceiptExpenseOfRecharge($this->assistant->crud->connection);
            $result = $receipt_instance->add();
        }
        else{
            $result->status = 1;
        }

        return $result;


    }


    public function add_payment(){
        $_REQUEST['document_id'] = $this->document_id;
        $_REQUEST['amount'] = $this->amount;

        /// edit balance from customer edit
        if (!($_REQUEST['edit_balance'] ?? 0)){
            $_REQUEST['bank_reconciliation'] = 1;
        }

        return (new Payment($this->assistant->crud->connection))->add();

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

                    $receipt = $this->add_receipt();
                    if ($receipt->status){
                        $debugger->data = $receipt->data;
                        if (!$this->auto_transaction_mode){

                            $payment = $this->add_payment();
                            if (!$payment->status){
                                $debugger->merge_issues_from_other($payment);
                            }
                            else{
                                /// app reference commission distribution
                                if (($payment->payment_status ?? 0) == 1){
                                    $receipt = $this->add_commission_receipt();
                                    if (!$receipt->status){
                                        $debugger->merge_issues_from_other($receipt);
                                    }
                                }

                            }
                        }

                    }
                    else{
                        $debugger->merge_issues_from_other($receipt);
                    }

                    if (!$debugger->issue_found()){
                        $debugger->status = 1;
                        $transaction->status = 1;
                        $debugger->add_message('Collection request received');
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