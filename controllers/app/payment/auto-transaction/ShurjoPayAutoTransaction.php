<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/27/2021
 * Time: 11:23 AM
 */

class ShurjoPayAutoTransaction extends AutoTransaction
{

    public function get_token_session(){
        return $_SESSION['payment_token'] ?? array(
                "token" => "",
                "store_id" => "",
                "token_type" => "",
                "execute_url" => "",
                "sp_code" => "",
                "massage" => 0,
                "TokenCreateTime" => 0,
                "expires_in" => 0,
                "refresh_token" => "",
                );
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
                    'username'=>$account_head->api_configuration['API_USERNAME'],
                    'password'=>$account_head->api_configuration['API_PASSWORD']
                );
                $url = curl_init(rtrim($account_head->api_configuration['base_url'],'/').'/get_token');
                $request_data_json=json_encode($request_data);
                $header = array(
                    'Content-Type:application/json',
//                    'username:'.$account_head->api_configuration['BKASH_CHECKOUT_URL_USER_NAME'],
//                    'password:'.$account_head->api_configuration['BKASH_CHECKOUT_URL_PASSWORD']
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
                if (($obj['token'] ?? '')){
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

            $profile_instance = new Customer($this->assistant->crud->connection);
            $profile_instance->update_properties($document_instance->receiver_id);

            $requestbody = array(
                'prefix' => $account_head->api_configuration['API_ORDER_PREFIX'],
                'token' => $this->get_token_session()['token'],
                'return_url' => $this->callback_url,
                'cancel_url' => $this->callback_url,
                'store_id' => $this->get_token_session()['store_id'],
                'amount' => $this->amount,
                'currency' => 'BDT',
                'intent' => 'sale',
                'payerReference' => $profile_instance->mobile ? $this->assistant->number->accurate_local_mobile_number($profile_instance->mobile) : "",
                'order_id' => $this->document_id,
                'customer_name' => $profile_instance->name,
                'customer_address' => $profile_instance->address ? $profile_instance->address : 'N/A',
                'customer_email' => $profile_instance->email ? $profile_instance->email : 'N/A',
                'customer_phone' => $profile_instance->mobile,
                'customer_city' => "N/A",
                'client_ip' => $this->assistant->client->getRealIpAddr(),
            );

            $url = curl_init(rtrim($account_head->api_configuration['base_url'],'/').'/secret-pay');
            $requestbodyJson = json_encode($requestbody);

            $header = array(
                'Content-Type:application/json',
                'Authorization: Bearer ' . $this->get_token_session()['token'],
            );
//            $header=array(
//                'Content-Type:application/json',
//                'Authorization: Bearer '.$token['token']
//            );

            curl_setopt($url, CURLOPT_HTTPHEADER, $header);
            curl_setopt($url, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($url, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($url, CURLOPT_POSTFIELDS, $requestbodyJson);
            curl_setopt($url, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($url, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
            $resultdata = curl_exec($url);
            curl_close($url);
            $obj = json_decode($resultdata,"true");
            if (($obj['checkout_url'] ?? '')){
                $debugger->data = $obj['checkout_url'];
                $this->paymentID = $obj['sp_order_id'];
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
        $debugger->status = 1;
        $debugger->data['trxID'] = $paymentID;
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
                'order_id' => $paymentID,
            );
            $url = curl_init(rtrim($account_head->api_configuration['base_url'],'/').'/verification');
            $requestbodyJson = json_encode($requestbody);

            $header = array(
                'Content-Type:application/json',
                'Authorization: Bearer ' . $this->get_token_session()['token'],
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
            $obj = $obj[0] ?? array();

            if (isset($obj['order_id'])){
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