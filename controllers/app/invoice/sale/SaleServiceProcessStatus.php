<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/2/2021
 * Time: 1:23 PM
 */

class SaleServiceProcessStatus
{
    public $model;
    public $assistant;

    use \App\SaleServiceProcessStatus\Model\SaleServiceProcessStatusTrait;
    use ActivityActionTrait;

    public $document_type_option_id = 1;
    public $document_type_id = 1;
    public $table_name = "invoice_sales";

    public function __construct($connection = null)
    {
        $this->model = new App\SaleServiceProcessStatus\Model\SaleServiceProcessStatus();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("invoice_sale_service_process_status",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }


    public function get_sale_service_process_status_list($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleServiceProcessStatus\Model\SaleServiceProcessStatusDocumentView());
        $sql = "left join invoice_sale_services on invoice_sale_services.id = invoice_sale_service_process_status.sale_service_id 
         left join services on services.id = invoice_sale_services.service_id 
        left join tags on tags.id = invoice_sale_service_process_status.status_id 
        left join profiles on profiles.user_id = invoice_sale_service_process_status.user_id 
        where invoice_sale_service_process_status.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("invoice_sale_service_process_status",$columns,$sql,$data,true);

        foreach ($result as $index => $item){
            $result[$index]['time'] = $this->assistant->time->text_date_time("",$item['time']);
        }
        return $result;

    }


    public function add(){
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

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;
                /// save status
                $this->create();

                (new SaleService($this->assistant->crud->connection))->update_status($this->sale_service_id,$this->status_id,$this->user_id);

                $this->save_activity($this->document_id,"process_status");

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
                $debugger_instance->status = 0;
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'sale_service_id' => 'required',
            'user_id' => 'required',
            'status_id' => 'required',

        ];

        $validation = $validation_instance->validate($rules);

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
        $this->sale_service_id = $_REQUEST['sale_service_id'] ?? $this->sale_service_id;
        $this->status_id = $_REQUEST['status_id'] ?? $this->status_id;
        $this->user_id = $_REQUEST['user_id'] ?? $this->user_id;
        $this->time = $this->assistant->time->current_time_stamp();

        return true;
    }


}