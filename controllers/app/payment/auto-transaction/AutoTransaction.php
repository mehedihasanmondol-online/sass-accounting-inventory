<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/27/2021
 * Time: 11:23 AM
 */

class AutoTransaction
{
    public $model;
    public $assistant;

    use \App\PaymentAutoTransaction\Model\PaymentAutoTransactionTrait;
    use ActivityActionTrait;
    public $assigned = 0;
    public $callback_url = "";

    public function __construct($connection=null)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->model = new App\PaymentAutoTransaction\Model\PaymentAutoTransaction();

        $this->callback_url = (new Server())->site_protocol()."://".$this->assistant->client->main_domain()."/auto-transaction-payment.php";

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

    public function get_token_session(){
        return $_SESSION['payment_token'] ?? array(
                "token_type" => "",
                "id_token" => "",
                "expires_in" => 0,
                "refresh_token" => "",
                );
    }

    public function get_token_session_bank_id(){
        return $_SESSION['payment_token_bank_id'] ?? 0;
    }



    public function set_token($expire_check=true){
        $debugger = new Debugger();
        try{

            if ($_REQUEST['bank_id'] != $this->get_token_session_bank_id()){
                unset($_SESSION['payment_token']);
                unset($_SESSION['payment_token_bank_id']);
            }

            if (!isset($_SESSION['payment_token'])){
                $bank_id = $_REQUEST['bank_id'] ?? 0;
                $account_head = new AccountHead($this->assistant->crud->connection);
                $account_head->update_properties($bank_id);
                if (!$account_head->api_configuration_type){
                    $debugger->add_message("Api configuration required");
                    return $debugger;
                }

                $request_data = array(
                    'app_key'=>$account_head->api_configuration['BKASH_CHECKOUT_URL_APP_KEY'],
                    'app_secret'=>$account_head->api_configuration['BKASH_CHECKOUT_URL_APP_SECRET']
                );
                $url = curl_init(rtrim($account_head->api_configuration['base_url'],'/').'/checkout/token/grant');
                $request_data_json=json_encode($request_data);
                $header = array(
                    'Content-Type:application/json',
                    'username:'.$account_head->api_configuration['BKASH_CHECKOUT_URL_USER_NAME'],
                    'password:'.$account_head->api_configuration['BKASH_CHECKOUT_URL_PASSWORD']
                );
                curl_setopt($url,CURLOPT_HTTPHEADER, $header);
                curl_setopt($url,CURLOPT_CUSTOMREQUEST, "POST");
                curl_setopt($url,CURLOPT_RETURNTRANSFER, true);
                curl_setopt($url,CURLOPT_POSTFIELDS, $request_data_json);
                curl_setopt($url,CURLOPT_FOLLOWLOCATION, 1);
                curl_setopt($url, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
                $resultdata = curl_exec($url);
                curl_close($url);
                $obj = json_decode($resultdata,"true");
                if (($obj['id_token'] ?? '')){
                    $obj['expire_time'] = $this->assistant->time->next_time(0,0,0,"Y-m-d H:i:s",null,$obj['expires_in']);
                    $_SESSION['payment_token'] = $obj;
                    $_SESSION['payment_token_bank_id'] = $_REQUEST['bank_id'];
                    $debugger->status = 1;
//                    $debugger->add_property("session_token",$obj);
                }
                else{
                    $debugger->add_error($account_head->api_configuration_type." payment token create failed!");
                    $debugger->add_property("Curl response",$resultdata);
                }

            }
            else{
                if ($expire_check){
                    /// check then token time expire will after 10 minute
                    $expire_time = $this->assistant->time->next_time(0,0,-10,"Y-m-d H:i:s",$_SESSION['payment_token']['expire_time']);
                    if ($this->assistant->time->current_time_stamp() >= $expire_time){
                        unset($_SESSION['payment_token']);
                        unset($_SESSION['payment_token_bank_id']);
                        $new_token = $this->set_token(false);
                        if (!$new_token->status){
                            $debugger->merge_issues_from_other($new_token);
                            return $debugger;
                        }

                    }
                }

                $debugger->status = 1;
            }

//

//            $_SESSION['payment_token'] = array(
//                "token_type" => "",
//                "id_token" => "",
//                "expires_in" => 0,
//                "refresh_token" => "",
//            );
//            $debugger->status = 1;

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger;
    }
    public function payment_create_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'amount' => 'required',
            'document_id' => 'required',
            'bank_id' => 'required',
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
        $this->bank_id = $_REQUEST['bank_id'] ?? $this->bank_id;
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

            $account_head = new AccountHead($this->assistant->crud->connection);
            $account_head->update_properties($this->bank_id);
            if (!$account_head->api_configuration_type){
                $debugger->add_message("Api configuration required");
                return $debugger;
            }

            $document_instance = new Document($this->assistant->crud->connection);
            $document_instance->update_properties($this->document_id);

            $profile_instance = new Profile($this->assistant->crud->connection);
            $profile_instance->update_properties($document_instance->receiver_id);
            $requestbody = array(
                'mode' => '0011',
                'amount' => $this->amount,
                'currency' => 'BDT',
                'intent' => 'sale',
//                'payerReference' => '01770618575',
                'payerReference' => $profile_instance->mobile ? $this->assistant->number->accurate_local_mobile_number($profile_instance->mobile) : "",
                'merchantInvoiceNumber' => $this->document_id,
                'callbackURL' => $this->callback_url
            );

            $url = curl_init(rtrim($account_head->api_configuration['base_url'],'/').'/checkout/create');
            $requestbodyJson = json_encode($requestbody);

            $header = array(
                'Content-Type:application/json',
                'Authorization:' . $this->get_token_session()['id_token'],
                'X-APP-Key:'.$account_head->api_configuration['BKASH_CHECKOUT_URL_APP_KEY']
            );

            curl_setopt($url, CURLOPT_HTTPHEADER, $header);
            curl_setopt($url, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($url, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($url, CURLOPT_POSTFIELDS, $requestbodyJson);
            curl_setopt($url, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($url, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
            $resultdata = curl_exec($url);
            curl_close($url);
            $obj = json_decode($resultdata,"true");
            if (($obj['bkashURL'] ?? '')){
                $debugger->data = $obj['bkashURL'];
                $this->paymentID = $obj['paymentID'];
                $this->assistant->crud->connection = (new Connection())->connection;
                $this->create();
                $debugger->add_property("paymentID",$this->paymentID);
                $debugger->status = 1;
            }
            else{
//                $debugger->add_property("prop",$requestbody);
                $debugger->add_error($account_head->api_configuration_type." payment create failed!");
                $debugger->add_property("Curl response",$resultdata);
            }


//            $this->paymentID = (new StringAction())->generateRandomString(10);
//            $debugger->data = (new Server())->site_protocol()."://".$this->assistant->client->main_domain()."/test-page.php?paymentID=".$this->paymentID;
//            $this->create();
//            $debugger->add_property("paymentID",$this->paymentID);
//            $debugger->status = 1;



        }catch (Exception $exception){
            $debugger->add_error($exception);
        }



        return $debugger;
    }

    public function execute_payment($paymentID){
        $debugger = new Debugger();
        try{

            $bank_id = $_REQUEST['bank_id'] ?? 0;
            $account_head = new AccountHead($this->assistant->crud->connection);
            $account_head->update_properties($bank_id);
            if (!$account_head->api_configuration_type){
                $debugger->add_message("Api configuration required");
                return $debugger;
            }

            $requestbody = array(
                'paymentID' => $paymentID,
            );
            $url = curl_init(rtrim($account_head->api_configuration['base_url'],'/').'/checkout/execute');
            $requestbodyJson = json_encode($requestbody);

            $header = array(
                'Content-Type:application/json',
                'Authorization:' . $this->get_token_session()['id_token'],
                'X-APP-Key:'.$account_head->api_configuration['BKASH_CHECKOUT_URL_APP_KEY']
            );

            curl_setopt($url, CURLOPT_HTTPHEADER, $header);
            curl_setopt($url, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($url, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($url, CURLOPT_POSTFIELDS, $requestbodyJson);
            curl_setopt($url, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($url, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
            $resultdata = curl_exec($url);
            curl_close($url);


            $obj = json_decode($resultdata,"true");

            if (($obj['statusCode'] ?? '1111') == '0000'){
                $debugger->data = $obj;
                $debugger->status = 1;
            }
            else{
                $debugger->add_error($resultdata);
                if (isset($obj['statusMessage'])){
                    $debugger->add_property("statusMessage",$obj['statusMessage']);
                }

            }
//            else{
//                $query_response = $this->query_payment($paymentID);
//                if ($query_response->status){
//                    $debugger->data = $query_response->data;
//                    $debugger->status = 1;
//                }
//                else{
//                    $debugger->merge_issues_from_other($query_response);
//                }
//            }




//
//            $debugger->status = 1;
//
//            $debugger->data = array(
//                "statusCode"=> "0000",
//              "statusMessage"=> "Successful",
//              "paymentID"=> "TR0011ON1565154754797",
//              "payerReference"=> "01770618575",
//              "customerMsisdn"=> "01770618575",
//              "trxID"=> "6H7801QFYM",
//              "amount"=> "15",
//              "transactionStatus"=> "Completed",
//              "paymentExecuteTime"=> "2019-08-07T11=>15=>56=>336 GMT+0600",
//              "currency"=> "BDT",
//              "intent"=> "sale",
//              "merchantInvoiceNumber"=> "MER1231"
//            );



        }catch (Exception $exception){
            $debugger->add_error($exception);
        }



        return $debugger;
    }
    public function query_payment($paymentID){
        $debugger = new Debugger();
        try{

            $bank_id = $_REQUEST['bank_id'] ?? 0;
            $account_head = new AccountHead($this->assistant->crud->connection);
            $account_head->update_properties($bank_id);
            if (!$account_head->api_configuration_type){
                $debugger->add_message("Api configuration required");
                return $debugger;
            }

            $requestbody = array(
                'paymentID' => $paymentID,
            );
            $url = curl_init(rtrim($account_head->api_configuration['base_url'],'/').'/checkout/payment/status');
            $requestbodyJson = json_encode($requestbody);

            $header = array(
                'Content-Type:application/json',
                'Authorization:' . $this->get_token_session()['id_token'],
                'X-APP-Key:'.$account_head->api_configuration['BKASH_CHECKOUT_URL_APP_KEY']
            );

            curl_setopt($url, CURLOPT_HTTPHEADER, $header);
            curl_setopt($url, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($url, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($url, CURLOPT_POSTFIELDS, $requestbodyJson);
            curl_setopt($url, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($url, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
            $resultdata = curl_exec($url);
            curl_close($url);


            $obj = json_decode($resultdata,"true");

            if (($obj['transactionStatus'] ?? 'Initiated') == 'Completed' ){
                $debugger->data = $obj;
                $debugger->status = 1;
            }
            else{
                $debugger->add_error($account_head->api_configuration_type." payment query failed!");
                $debugger->add_error($resultdata);
            }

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