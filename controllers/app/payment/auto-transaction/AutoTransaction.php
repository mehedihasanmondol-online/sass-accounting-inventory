<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/27/2021
 * Time: 11:23 AM
 */

class AutoTransaction
{
    private $model;
    public $assistant;

    use \App\PaymentAutoTransaction\Model\PaymentAutoTransactionTrait;
    use ActivityActionTrait;

    private $base_url = "";

    public $assigned = 0;

    public function __construct($connection=null)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->model = new App\PaymentAutoTransaction\Model\PaymentAutoTransaction();

    }

    public function update_properties($paymentID){
        $columns = $this->assistant->crud->columns_by_model(new App\PaymentAutoTransaction\Model\PaymentAutoTransactionView());
        $sql = "
        where payment_auto_transactions.paymentID = :paymentID ";
        $result = $this->assistant->crud->retriever("payment_auto_transactions",$columns,$sql,array(
            ":paymentID" => $paymentID
        ));

        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        return true;
    }


    public function set_token_session($data){
        $_SESSION['payment_token'] = $data;
    }
    public function get_token_session(){
        return $_SESSION['payment_token'] ?? array(
                "token_type" => "Bearer",
                "id_token" => "test_id_token_value",
                "expires_in" => 3600,
                "refresh_token" => "test_refresh_token_value",
            );
    }


    public function set_token(){
        $debugger = new Debugger();
        $this->set_token_session(array(
            "token_type" => "Bearer",
            "id_token" => "test_id_token_value",
            "expires_in" => 3600,
            "refresh_token" => "test_refresh_token_value",
        ));

        $debugger->status = 1;
        return $debugger;
    }
    public function payment_create_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'amount' => 'required',
            'document_id' => 'required',
            'bank_id' => 'required',
            'api_type' => 'required',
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

    public function payment_create_form_data_collection(){
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        $this->amount = $_REQUEST['amount'] ?? $this->amount;
        $this->active = 0;
        $this->bank_id = $_REQUEST['bank_id'] ?? $this->bank_id;;
        return true;
    }

    public function create_payment(){
        $debugger = new Debugger();
        try{
            $validation = $this->payment_create_data_validation();
            if (!$validation->status){
                $debugger->merge_issues_from_other($validation);
                return $debugger;
            }

            $this->payment_create_form_data_collection();


            $callbackURL=$this->assistant->client->main_domain();
//            $requestbody = array(
//                'mode' => '0011',
//                'amount' => '10',
//                'currency' => 'BDT',
//                'intent' => 'sale',
//                'payerReference' => '01770618575',
//                'merchantInvoiceNumber' => 'commonPayment001',
//                'callbackURL' => $callbackURL
//            );
//            $url = curl_init($this->base_url.'/v1.2.0-beta/tokenized/checkout/create');                     $requestbodyJson = json_encode($requestbody);
//
//            $header = array(
//                'Content-Type:application/json',
//                'Authorization:' . $this->get_token_session()['id_token'],
//                'X-APP-Key:shared_app_key'
//            );
//
//            curl_setopt($url, CURLOPT_HTTPHEADER, $header);
//            curl_setopt($url, CURLOPT_CUSTOMREQUEST, "POST");
//            curl_setopt($url, CURLOPT_RETURNTRANSFER, true);
//            curl_setopt($url, CURLOPT_POSTFIELDS, $requestbodyJson);
//            curl_setopt($url, CURLOPT_FOLLOWLOCATION, 1);
//            curl_setopt($url, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
//            $resultdata = curl_exec($url);
//            curl_close($url);
//

//            $obj = json_decode($resultdata,"true");
//            $debugger->data = $obj['bkashURL'];
//            $this->paymentID = $obj['paymentID'];
//
            $this->paymentID = (new StringAction())->generateRandomString(10);
            $debugger->data = (new Server())->site_protocol()."://".$this->assistant->client->main_domain()."/test-page.php?paymentID=".$this->paymentID;
            $this->create();
            $debugger->add_property("paymentID",$this->paymentID);
            $debugger->status = 1;



        }catch (Exception $exception){
            $debugger->add_error($exception);
        }



        return $debugger;
    }
    public function execute_payment($paymentID){
        $debugger = new Debugger();
        try{
            $callbackURL=$this->assistant->client->main_domain();
//            $requestbody = array(
//                'mode' => '0011',
//                'amount' => '10',
//                'currency' => 'BDT',
//                'intent' => 'sale',
//                'payerReference' => '01770618575',
//                'merchantInvoiceNumber' => 'commonPayment001',
//                'callbackURL' => $callbackURL
//            );
//            $url = curl_init($this->base_url.'/v1.2.0-beta/tokenized/checkout/create');                     $requestbodyJson = json_encode($requestbody);
//
//            $header = array(
//                'Content-Type:application/json',
//                'Authorization:' . $this->get_token_session()['id_token'],
//                'X-APP-Key:shared_app_key'
//            );
//
//            curl_setopt($url, CURLOPT_HTTPHEADER, $header);
//            curl_setopt($url, CURLOPT_CUSTOMREQUEST, "POST");
//            curl_setopt($url, CURLOPT_RETURNTRANSFER, true);
//            curl_setopt($url, CURLOPT_POSTFIELDS, $requestbodyJson);
//            curl_setopt($url, CURLOPT_FOLLOWLOCATION, 1);
//            curl_setopt($url, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
//            $resultdata = curl_exec($url);
//            curl_close($url);
//

//            $obj = json_decode($resultdata,"true");
//            $debugger->data = $obj['bkashURL'];
//            $this->paymentID = $obj['paymentID'];
//
            $debugger->status = 1;
            
            $debugger->data = array(
                "statusCode"=> "0000",
              "statusMessage"=> "Successful",
              "paymentID"=> "TR0011ON1565154754797",
              "payerReference"=> "01770618575",
              "customerMsisdn"=> "01770618575",
              "trxID"=> "6H7801QFYM",
              "amount"=> "15",
              "transactionStatus"=> "Completed",
              "paymentExecuteTime"=> "2019-08-07T11=>15=>56=>336 GMT+0600",
              "currency"=> "BDT",
              "intent"=> "sale",
              "merchantInvoiceNumber"=> "MER1231"
            );



        }catch (Exception $exception){
            $debugger->add_error($exception);
        }



        return $debugger;
    }

    public function create(){
        //save PaymentAutoTransaction
        return $this->assistant->crud->creator("payment_auto_transactions",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }
    public function update_status($paymentID,$status=1){
        //update PaymentAutoTransaction
        return $this->assistant->crud->modifier("payment_auto_transactions","where paymentID = :paymentID",array(
            "updates" => array(
                "active" => $status
            ),
            "condition_data" => array(
                ":paymentID" => $paymentID
            )
        ));

    }



}