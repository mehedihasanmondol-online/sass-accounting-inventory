<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/8/2021
 * Time: 11:48 AM
 */

class DeliveryChallan
{
    public $model;
    public $assistant;

    use \App\DeliveryChallan\Model\DeliveryChallanTrait;

    public $document_type_option_id = 3;
    public $document_type_id = 1;
    public $document_id = '';
    public $sale_document_id = '';
    public $branch_id = "";

    public $items = array();
    public $sale_document_info;

    public function __construct($connection = null,$sale_document_id="",$items=array())
    {
        $this->model = new App\DeliveryChallan\Model\DeliveryChallan();
        $this->assistant = new CommonAssistant($connection);
        $this->sale_document_id = $sale_document_id;
        $this->items = $items;

        $this->sale_document_info = new Document($this->assistant->crud->connection);
        $this->sale_document_info->update_properties($sale_document_id);

    }
    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\DeliveryChallan\Model\DeliveryChallanView());
        $sql = "
        where invoice_delivery_challans.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("invoice_delivery_challans",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function get_delivery_challan(){
        return $this->assistant->crud->object_vars_by_model(new App\DeliveryChallan\Model\DeliveryChallanView(),$this);
    }

    public function create(){
        //save delivery challan
        $this->assistant->crud->creator("invoice_delivery_challans",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function save_challan_items(){
        $challan_item_instance = new DeliveryChallanItem($this->assistant->crud->connection);
        $sale_item_instance = new SaleItem($this->assistant->crud->connection);
        foreach ($this->items as $item){
            $challan_item_instance->document_id = $this->document_id;
            $challan_item_instance->branch_item_id = $item['branch_item_id'];
            $challan_item_instance->quantity = $item['quantity'];
            $challan_item_instance->flat_quantity = $item['flat_quantity'];
            $challan_item_instance->rate = $item['rate'];
            $challan_item_instance->line_total = $item['rate'] * $item['quantity'];
            $challan_item_instance->invoice_bonus_quantity_avilable = $item['invoice_bonus_available'];
            $challan_item_instance->create();

            /// sale item delivered quantity update
            $sale_item_instance->item_delivered_increment($item['flat_quantity'],$item['branch_item_id'],$this->sale_document_id);
        }
    }

    public function calculation(){
        $this->total_amount = 0;
        foreach ($this->items as $item){
            $this->total_amount += $item['rate'] * $item['quantity'];
        }
    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'issue_date' => 'date',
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
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        return true;
    }

    public function generate_accounts(){
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();
        $accounts_manager_instance = new AccountsManager(null,$this->document_id,$setting_instance->stock_business_type_id,$this->branch_id,3);
        $element_map_instance = new DocumentElementsInAccounts($this->assistant->crud->connection);
        $elements_map = $element_map_instance->get_element_maps($setting_instance->stock_business_type_id,$this->document_type_option_id);

        $stock_item_account_id = $element_map_instance->get_element_account_id(7,$elements_map);

        foreach ($this->items as $item){
            $accounts_manager_instance->add_registry($stock_item_account_id,$this->sale_document_info->receiver_id,$item['flat_quantity'],"Delivery item ".$item['name'],$item['branch_item_id']);
        }

        return $accounts_manager_instance->execute();
    }
    public function add(){
        $debugger_instance = new Debugger();

        $this->calculation();
        $validation = $this->form_data_validation();
        if (!$validation->status){
            $debugger_instance->merge_issues_from_other($validation);
            return $debugger_instance;
        }
        $this->form_data_collection();

        new MysqlTransaction(function ($transaction) use(&$debugger_instance){

            $this->assistant->crud->connection = $transaction->connection;

            $document_instance = new Document($this->assistant->crud->connection);
            $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->sale_document_info->branch_id,$this->sale_document_info->receiver_id);
            $this->document_id = $document_info->document_id;

            /// save challan information
            $this->create();

            //save challan items information
            $this->save_challan_items();

            /// save accounts entries
            $generate_accounts = $this->generate_accounts();
            if (!$generate_accounts->status){
                $debugger_instance->merge_issues_from_other($generate_accounts);
            }

            $debugger_instance->add_property("document_id",$this->document_id);
            if (!$debugger_instance->issue_found()){
                $debugger_instance->status = 1;
                $transaction->status = 1;
            }

        },function ($transaction) use(&$debugger_instance){/// on error call back
            $debugger_instance->add_error($transaction->error);
        });

        return $debugger_instance;
    }
}