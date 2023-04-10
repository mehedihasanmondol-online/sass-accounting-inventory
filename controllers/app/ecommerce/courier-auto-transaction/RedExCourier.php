<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/27/2021
 * Time: 11:23 AM
 */

class RedExCourier
{
    private $model;
    public $assistant;

    use \App\CourierAutoTransaction\Model\CourierAutoTransactionTrait;
    use ActivityActionTrait;
    public $assigned = 0;
    public $callback_url = "";
    public $base_url = "https://openapi.redx.com.bd/v1.0.0-beta/";

    public $access_token = "";


    public function __construct($connection=null,$access_token)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->model = new App\CourierAutoTransaction\Model\CourierAutoTransaction();
//        $this->access_token = "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxNjk5MjEiLCJpYXQiOjE2NzgwODY1ODQsImlzcyI6Ilp5SW05bGZvT0hrQ1U2V0hncHdlOUZpakRUN1FzQXpnIiwic2hvcF9pZCI6MTY5OTIxLCJ1c2VyX2lkIjoyNDQ4MzJ9.BpQpwpinAsPS_WuW4F-H9QCkcrNAvVsvRSKx1teiDbY";

        if ((new Server())->is_localhost()){
            $this->base_url = "https://sandbox.redx.com.bd/v1.0.0-beta/";
        }

        $this->access_token = $access_token;
    }
    public function get_access_token(){
        return $this->access_token;

    }
    public function get_tracking_url($tracking_id){
        return "https://redx.com.bd/track-global-parcel/?trackingId=$tracking_id";

    }



    public function get_areas(){
        $areas = array();

        $url = curl_init(rtrim($this->base_url,'/').'/areas');
        $header = array(
            'API-ACCESS-TOKEN: Bearer '.$this->get_access_token()
        );
        curl_setopt($url,CURLOPT_HTTPHEADER, $header);
        curl_setopt($url, CURLOPT_RETURNTRANSFER,true);
        curl_setopt($url, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($url, CURLOPT_SSL_VERIFYHOST, false);
        $resultdata = curl_exec($url);
        curl_close($url);
        $obj = json_decode($resultdata,"true");
        if (isset($obj['areas'])){
            $areas = $obj['areas'];
//            if ((new Server())->is_localhost()){
//                $areas[] = array(
//                    "id"=> 2,
//                    "name"=> "Kushtia area",
//                    "post_code"=> 1214,
//                    "district_name"=> "KUshtai",
//                    "division_name"=> "Khulna",
//                    "zone_id"=> 2
//                );
//                $areas[] = array(
//                    "id"=> 3,
//                    "name"=> "Meherpur area",
//                    "post_code"=> 1213,
//                    "district_name"=> "Meherpur",
//                    "division_name"=> "Meherpur",
//                    "zone_id"=> 3
//                );
//
//            }
        }
        else{
            throw new Exception("Some error from server when get areas ".$resultdata);
        }

        return $areas;
    }

    public function get_pickup_stores(){
        $pickup_stores = array();

        $url = curl_init(rtrim($this->base_url,'/').'/pickup/stores');
        $header = array(
            'API-ACCESS-TOKEN: Bearer '.$this->get_access_token()
        );
        curl_setopt($url,CURLOPT_HTTPHEADER, $header);
        curl_setopt($url, CURLOPT_RETURNTRANSFER,true);
        curl_setopt($url, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($url, CURLOPT_SSL_VERIFYHOST, false);
        $resultdata = curl_exec($url);
        curl_close($url);
        $obj = json_decode($resultdata,"true");
        if (isset($obj['pickup_stores'])){
            $pickup_stores = $obj['pickup_stores'];
        }
        else{
            throw new Exception("Some error from server when get pickup stores ".$resultdata);
        }

        return $pickup_stores;
    }




    public function get_parcel_details($tracking_id){
        $parcel = array();

        $url = curl_init(rtrim($this->base_url,'/').'/parcel/info/'.$tracking_id);
        $header = array(
            'API-ACCESS-TOKEN: Bearer '.$this->get_access_token()
        );
        curl_setopt($url,CURLOPT_HTTPHEADER, $header);
        curl_setopt($url, CURLOPT_RETURNTRANSFER,true);
        curl_setopt($url, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($url, CURLOPT_SSL_VERIFYHOST, false);
        $resultdata = curl_exec($url);
        curl_close($url);
        $obj = json_decode($resultdata,"true");
        if (isset($obj['parcel'])){
            $parcel = $obj['parcel'];
            $parcel['status'] = $parcel['status'] ?? 'pickup-pending';

            if ($parcel['status'] == 'returned'){
                if ($this->is_partial_return($tracking_id)){
                    $parcel['status'] = 'partial-returned';
                }

            }


        }
        else{
            throw new Exception("Some error from server when get parcel details ".$resultdata);
        }

        return $parcel;
    }

    public function is_partial_return($tracking_id){
        $result = false;

        $url = curl_init(rtrim($this->base_url,'/').'/parcel/track/'.$tracking_id);
        $header = array(
            'API-ACCESS-TOKEN: Bearer '.$this->get_access_token()
        );
        curl_setopt($url,CURLOPT_HTTPHEADER, $header);
        curl_setopt($url, CURLOPT_RETURNTRANSFER,true);
        curl_setopt($url, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($url, CURLOPT_SSL_VERIFYHOST, false);
        $resultdata = curl_exec($url);
        curl_close($url);
        $obj = json_decode($resultdata,"true");
        if (isset($obj['tracking'])){
            if ((new ArrayAction())->query_in_array($obj['tracking'],array(
                "message_en" => "Partial Parcel is being returned"
            ))){
                $result = true;
            }
        }
        else{
            throw new Exception("Some error from server when get parcel tracking ".$resultdata);
        }

        return $result;
    }

    public function parcel_last_status($tracking_id){
        $result = 'Not found';

        $url = curl_init(rtrim($this->base_url,'/').'/parcel/track/'.$tracking_id);
        $header = array(
            'API-ACCESS-TOKEN: Bearer '.$this->get_access_token()
        );
        curl_setopt($url,CURLOPT_HTTPHEADER, $header);
        curl_setopt($url, CURLOPT_RETURNTRANSFER,true);
        curl_setopt($url, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($url, CURLOPT_SSL_VERIFYHOST, false);
        $resultdata = curl_exec($url);
        curl_close($url);
        $obj = json_decode($resultdata,"true");
        if (isset($obj['tracking'])){
            $result = $obj['tracking'][count($obj['tracking']) - 1]['message_bn'];
        }
        else{
            throw new Exception("Some error from server when get parcel tracking ".$resultdata);
        }

        return $result;
    }




    public function create_parcel($data){
        $tracking_id = "";

        $url = curl_init(rtrim($this->base_url,'/').'/parcel');
        $header = array(
            'API-ACCESS-TOKEN: Bearer '.$this->get_access_token(),
            'Content-Type: application/json '
        );

        $request_data_json=json_encode($data);
        curl_setopt($url,CURLOPT_HTTPHEADER, $header);
        curl_setopt($url,CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($url,CURLOPT_RETURNTRANSFER, true);
        curl_setopt($url,CURLOPT_POSTFIELDS, $request_data_json);
        curl_setopt($url,CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($url, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        $resultdata = curl_exec($url);
        curl_close($url);
        $obj = json_decode($resultdata,"true");
        if (isset($obj['tracking_id'])){
            $tracking_id = $obj['tracking_id'];
        }
        else{
            throw new Exception("Some error from server when create parcel ".$resultdata);
        }

        return $tracking_id;
    }
    public function create_pickup_store($data){
        $pickup_store_id = "";

        $url = curl_init(rtrim($this->base_url,'/').'/pickup/store');
        $header = array(
            'API-ACCESS-TOKEN: Bearer '.$this->get_access_token(),
            'Content-Type: application/json'
        );

        $request_data_json=json_encode($data);
        curl_setopt($url,CURLOPT_HTTPHEADER, $header);
        curl_setopt($url,CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($url,CURLOPT_RETURNTRANSFER, true);
        curl_setopt($url,CURLOPT_POSTFIELDS, $request_data_json);
        curl_setopt($url,CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($url, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        $resultdata = curl_exec($url);
        curl_close($url);
        $obj = json_decode($resultdata,"true");
        if (isset($obj['id'])){
            $pickup_store_id = $obj['id'];
        }
        else{
            throw new Exception("Some error from server when create pickup store ".$resultdata);
        }

        return $pickup_store_id;
    }





}