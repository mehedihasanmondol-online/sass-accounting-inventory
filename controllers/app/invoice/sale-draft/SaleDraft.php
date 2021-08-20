<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 8:37 AM
 */

class SaleDraft
{
    public $model;
    public $assistant;

    use \App\Sale\Model\SaleTrait;
    use SupportImageActionTrait;

    public $document_type_option_id = 21;
    public $document_type_id = 1;
    public $sale_document_id = "";
    public $branch_id = "";
    public $receiver_id = "";


    public function __construct($connection = null)
    {
        $this->model = new App\SaleDraft\Model\SaleDraft();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_list($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $document_id = $requirement['document_id'] ?? '';

        $multiple_result = true;
        if ($document_id){
            $multiple_result = false;
        }

        $columns = $this->assistant->crud->columns_by_model(new App\SaleDraft\Model\SaleDraftBasicView());
        $sql = "left join documents on documents.document_id = invoice_draft_sales.document_id 
        left join customers on customers.user_id = documents.receiver_id 
        
        where documents.active != :delete and documents.branch_id = :branch_id ";
        $data = array(
            ":delete" => 2,
            ":branch_id" => $this->assistant->client->logged_branch_id(),
        );
        if ($document_id){
            $sql .= ' and invoice_draft_sales.document_id = :document_id ';
            $data[':document_id'] = $document_id;
        }

        if ($limit and !$document_id){
            $sql .= " order by invoice_draft_sales.id desc limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("invoice_draft_sales",$columns,$sql,$data,$multiple_result);

        if ($multiple_result){
            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['doc_time'] = $this->assistant->time->text_date_time("d M",$item['time']);
            }
        }
        elseif($debugger->data){
            $debugger->data['doc_time'] = $this->assistant->time->text_date_time("d M",$debugger->data['time']);
        }

        $debugger->status = 1;
        return $debugger;

    }
    public function get_draft_document($document_id){

        $columns = $this->assistant->crud->columns_by_model(new App\SaleDraft\Model\SaleDraftDocumentView());
        $sql = " left join documents on documents.document_id = invoice_draft_sales.document_id 
        where invoice_draft_sales.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $draft_document = new \App\SaleDraft\Model\SaleDraftDocumentView();


        foreach ($this->assistant->crud->retriever("invoice_draft_sales",$columns,$sql,$data) as $key => $value){
            $draft_document->$key = $value;
        }
        
        $draft_document_custom_property_view = new \App\SaleDraft\Model\SaleDocumentCustomPropertyView();
        $array_instance = new ArrayAction();
        $invoice_instance = new InvoiceType();
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        $draft_item_instance = new SaleDraftItem($this->assistant->crud->connection);
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($invoice_instance->options,array(
            "id" => $this->document_type_option_id
        ));

        if ($filter){
            $draft_document_custom_property_view->document_type_option_name = $filter['name'];
        }
        if ($draft_document->document_id){
            $draft_document_custom_property_view->items = $draft_item_instance->get_draft_sale_items($document_id);
            $draft_document_custom_property_view->coordinator_ids = $coordinator_instance->get_coordinator_ids($document_id);

            $draft_document->total_labor_cost = $this->assistant->number->amount($draft_document->total_labor_cost,2);
            $draft_document->total_transport_cost = $this->assistant->number->amount($draft_document->total_transport_cost,2);
            $draft_document->discount = $this->assistant->number->amount($draft_document->discount,2);
            $draft_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($draft_document_custom_property_view->support_images){
                $draft_document_custom_property_view->support_image_available = 1;
            }

        }

        return array_merge($this->assistant->crud->object_vars_by_model(new \App\SaleDraft\Model\SaleDraftDocumentView(),$draft_document),get_object_vars($draft_document_custom_property_view));


    }

    
    public function create(){
        //save undelivered draft
        $this->assistant->crud->creator("invoice_draft_sales",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'document_id' => 'required',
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
        $this->sale_document_id = $_REQUEST['document_id'] ?? $this->sale_document_id;
        $document_instance = new Document($this->assistant->crud->connection);
        $document_instance->update_properties($this->sale_document_id);
        $this->receiver_id = $document_instance->receiver_id;
        $this->branch_id = $document_instance->branch_id;

        return true;
    }


    public function copy_sale_table(){
        $sale_instance = new Sale($this->assistant->crud->connection);
        $sale_instance->update_properties($this->sale_document_id);
        foreach (get_object_vars(new \App\SaleDraft\Model\SaleDraftCopyView()) as $key => $value){
            if ($value){
                $this->$key = $sale_instance->$key;
            }
        }
        $this->create();

    }


    public function copy_sale_items_table(){
        $sale_draft_item_instance = new SaleDraftItem($this->assistant->crud->connection);
        $sale_item_instance = new SaleItem($this->assistant->crud->connection);
        $sale_items = $sale_item_instance->get_copy_sale_items($this->sale_document_id);
        $sale_draft_item_instance->document_id = $this->document_id;
        foreach ($sale_items as $item){
            foreach (get_object_vars(new \App\SaleDraftItem\Model\SaleDraftCopyItemView()) as $key => $value){
                if ($value and ($item[$key] ?? '')){
                    $sale_draft_item_instance->$key = $item[$key];
                }
            }
            $sale_draft_item_instance->create();
        }

    }

    public function copy_coordinator_table(){
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        $coordinators = $coordinator_instance->get_coordinators($this->sale_document_id);

        $coordinator_instance->document_id = $this->document_id;
        foreach ($coordinators as $item){
            foreach (get_object_vars(new \App\Coordinator\Model\CoordinatorView()) as $key => $value){
                if ($value and ($item[$key] ?? '')){
                    $coordinator_instance->$key = $item[$key];
                }
            }
            $coordinator_instance->create();
        }

    }

    public function copy_support_image_table(){
        $file_instance = new FileAction();
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $support_images = $support_image_instance->get_images($this->sale_document_id);

        $support_image_instance->support_id = $this->document_id;
        $support_image_instance->active = 1;
        $support_image_instance->time = $this->assistant->time->current_time_stamp();
        foreach ($support_images as $item){
            foreach (get_object_vars(new \Record\SupportImage\Model\SupportImageView()) as $key => $value){
                if ($value and ($item[$key] ?? '')){
                    if ($key == "image"){
                        $item[$key] = $file_instance->file_copier($item[$key],$this->document_id);
                    }
                    $support_image_instance->$key = $item[$key];
                }
            }
            $support_image_instance->create();
        }

    }

    public function add(){
        $debugger_instance = new Debugger();
        try{
            $validation = $this->form_data_validation();
            if (!$validation->status){
                $debugger_instance->merge_issues_from_other($validation);
                return $debugger_instance;
            }
            $this->form_data_collection();

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;
                $document_instance = new Document($this->assistant->crud->connection);
                $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->branch_id,$this->receiver_id);
                $this->document_id = $document_info->document_id;

                /// save information
                $this->copy_sale_table();
                $this->copy_sale_items_table();
                $this->copy_coordinator_table();
                $this->copy_support_image_table();

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                    $debugger_instance->add_message('Saved in draft');
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);
        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }


        return $debugger_instance;

    }


    public function draft_to_sale(){
        $debugger_instance = new Debugger();
        try{
            $validation = $this->form_data_validation();
            if (!$validation->status){
                $debugger_instance->merge_issues_from_other($validation);
                return $debugger_instance;
            }

            $this->document_id = $_REQUEST['document_id'] ?? '';

            $document_instance = new Document($this->assistant->crud->connection);
            $document_instance->update_properties($this->document_id);
            if ($document_instance->active == 2){
                $debugger_instance->add_message("Draft deleted");
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance,$document_instance){

                $this->assistant->crud->connection = $transaction->connection;
                $sale_instance = new Sale($this->assistant->crud->connection);
                $support_image_instance = new SupportImage($this->assistant->crud->connection);
                $sale_save = $sale_instance->add();
                if (!$sale_save->status){
                    $debugger_instance->merge_issues_from_other($sale_save);
                }
                else{
                    $delete = $this->delete($this->document_id);
                    if (!$delete->status){
                        $debugger_instance->merge_issues_from_other($delete);
                    }
                }
                $support_image_instance->change_support_id($this->document_id,$sale_save->document_id);

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                    $debugger_instance->add_message('Saved to sale');
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);
        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }


        return $debugger_instance;
    }

    public function delete($document_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($document_id){
                $this->assistant->crud->connection = $transaction->connection;

                $document_instance = new Document($this->assistant->crud->connection);
                $document_instance->delete($document_id);
                $transaction->status = 1;


            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message("Delete successful");
        }
        return $debugger;
    }

}