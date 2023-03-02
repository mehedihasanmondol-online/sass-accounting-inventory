<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/27/2021
 * Time: 11:23 AM
 */

class CourierAutoTransaction
{
    private $model;
    public $assistant;

    use \App\CourierAutoTransaction\Model\CourierAutoTransactionTrait;
    use ActivityActionTrait;
    public $assigned = 0;
    public $api_id = 0;
    public $charge = 0;
    public $token = "";

    public $APIs = array();
    public function __construct($connection=null)
    {
        $this->assistant = new CommonAssistant($connection);
        $this->model = new App\CourierAutoTransaction\Model\CourierAutoTransaction();

        $this->APIs = array(
            "Courier","RedEx"
        );//// 0 index for Courier selection option
    }

    public function is_courier_exist(){
        $sql = " where api_id = :api_id and active != :active ";

        $sql_data = array(
            ":api_id" => $this->api_id,
            ":active" => 2,
        );
        /// editable is true name will be with not self user id
        if ($this->id){
            $sql .= " and id != :id";
            $sql_data[":id"] = $this->id;
        }
        return $this->assistant->crud->retriever("couriers","id",$sql,$sql_data);

    }

    public function copy_from_api(){
        $debugger = new Debugger();
        $price_rule_instance = new CourierPricingRule($this->assistant->crud->connection);
        $tag_instance = new Tag($this->assistant->crud->connection);
        $courier_instance = new Courier($this->assistant->crud->connection);

        $api_areas = (new RedExCourier($this->assistant->crud->connection))->get_areas();


        foreach ($api_areas as $area){
            $_REQUEST['unit'] = array();
            $_REQUEST['rate'] = array();
            $_REQUEST['name'] = $this->APIs[$this->api_id]." ".$area['name'];
            $_REQUEST['unit'][] = 100000;
            $_REQUEST['rate'][] = $this->charge;

            $add_rule = $price_rule_instance->add();

            if (!$add_rule->status){
                $debugger->merge_issues_from_other($add_rule);
            }
            else{
                $area_tag_id = 0;
                $tag_instance->update_properties_by_tag($area['name'],"courier_area");
                if ($tag_instance->assigned){
                    $area_tag_id = $tag_instance->id;
                }
                else{
                    $tag_instance->assign();
                    $area_tag_id = $tag_instance->id;
                }


                $_REQUEST['area'] = array();
                $_REQUEST['rule'] = array();
                $_REQUEST['area'][] = $area_tag_id;
                $_REQUEST['rule'][] = $price_rule_instance->id;

            }
        }



        if (!$debugger->issue_found()){
            $_REQUEST['name'] = $this->APIs[$this->api_id];
            $_REQUEST['active'] = 1;

            $add_courier = $courier_instance->add();

            if (!$add_courier->status){
                $debugger->merge_issues_from_other($add_courier);
            }
            else{
                $debugger->status = 1;
            }
        }


        return $debugger;

    }

    public function import(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->import_form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->import_form_data_collection();

            /// নাম duplicate  কিনা চেক করে নিতে হবে। // step 3
            $name_exist = $this->is_courier_exist();
            if ($name_exist){
                $debugger_instance->add_message($this->APIs[$this->api_id]." already imported");
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                $copy = $this->copy_from_api();
                if (!$copy->status){
                    $debugger_instance->merge_issues_from_other($copy);
                }
                $this->id = $this->assistant->crud->last_insert_id();
                $debugger_instance->data['id'] = $this->id;
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->add_message("Courier import done");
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
    public function import_form_data_validation($update_areas=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $areas = [
            'token'                  => 'required',
            'api_id'                  => 'required',
            'charge'                  => 'numeric|positive_number',
        ];
        $areas = array_merge($areas,$update_areas);

        $validation = $validation_instance->validate($areas,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function import_form_data_collection(){

        $this->active = 0;
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->api_id = $_REQUEST['api_id'] ?? $this->api_id;
        $this->token = $_REQUEST['token'] ?? $this->token;
        $this->charge = $_REQUEST['charge'] ?? $this->charge;

        return true;
    }




}