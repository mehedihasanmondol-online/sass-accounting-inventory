<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/13/2021
 * Time: 12:05 PM
 */

class UndeliveredCancel
{
    public $model;
    public $assistant;

    use \App\SaleUndeliveredCancel\Model\SaleUndeliveredCancelTrait;
    use SupportImageActionTrait;

    public $document_type_option_id = 5;
    public $document_type_id = 1;
    public $document_id = '';
    public $sale_document_id = '';
    public $branch_id = "";
    public $receiver_id = "";

    public $items = array();
    public $items_units = array();
    public $item_ids = array();
    public $branch_item_ids = array();

    public $sale_document_info;

    public function __construct($connection = null)
    {
        $this->model = new App\SaleUndeliveredCancel\Model\SaleUndeliveredCancel();
        $this->assistant = new CommonAssistant($connection);

    }
    public function create(){
        //save undelivered cancel
        $this->assistant->crud->creator("invoice_undelivered_cancel_records",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }



    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'document_id' => 'required',
            'branch_item_id' => 'array|required',
            'branch_item_id.*' => 'required',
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
        $id_information_instance = new IdInformation();
        $this->sale_document_id = $_REQUEST['document_id'] ?? $this->sale_document_id;
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->branch_item_ids = $_REQUEST['branch_item_id'] ?? $this->branch_item_ids;

        foreach ($this->branch_item_ids as $branch_item_id){
            $this->item_ids[] = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));
        }

        $this->document_id_of = $this->sale_document_id;
        $this->sale_document_info = new Document($this->assistant->crud->connection);
        $this->sale_document_info->update_properties($this->sale_document_id);
        $this->receiver_id = $this->sale_document_info->receiver_id;
        $this->branch_id = $this->sale_document_info->branch_id;

        return true;
    }


    public function form_data_item_collection(){
        $array_instance = new ArrayAction();
        $undelivered_instance = new SaleUndelivered($this->assistant->crud->connection);
        $undelivered_items = $undelivered_instance->get_undelivered_sale_items($this->sale_document_id);
        $quantities = $_REQUEST['quantity'] ?? array();
        $remarks = $_REQUEST['remarks'] ?? array();
        $this->assistant->print_array($quantities);
        foreach ($this->branch_item_ids as $index => $branch_item_id){
            $process = $_REQUEST["undelivered_select_".$branch_item_id] ?? false;
            $sale_item = $array_instance->query_in_array($undelivered_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if ($process and $sale_item){
                $quantity = $quantities[$index] ?? 0;
                $remark = $remarks[$index] ?? '';
                $this->items[] = array(
                    "branch_item_id" => $branch_item_id,
                    "quantity" => $quantity,
                    "rate" => $sale_item['rate'],
                    "name" => $sale_item['name'],
                    "remark" => $remark,
                    "unit_id" => $sale_item['unit_id'],
                    "default_unit_id" => $sale_item['default_unit_id'],
                    "item_id" => $sale_item['item_id'],
                    "line_total" => $quantity * $sale_item['rate'],
                );
                $this->assistant->print_line($quantity);
                $this->assistant->print_line($sale_item['selected_unit_undelivered_quantity']);
                $number_action = new NumberAction();
                var_dump($quantity);
                echo gettype($sale_item['selected_unit_undelivered_quantity']);
                if ($number_action->number($quantity) > $sale_item['selected_unit_undelivered_quantity']){
                    throw new Exception("bit");
                }
                else{
                    throw new Exception("small");
                }

                if ($quantity > $sale_item['selected_unit_undelivered_quantity']){
                    throw new Exception("Too more cancel not allow in ".$sale_item['name']);
                }
            }
        }
    }
    public function calculation(){
        $this->total_amount = 0;
        foreach ($this->items as $index => $item){
            $this->total_amount += $item['rate'] * $item['quantity'];
        }
    }

    public function save_cancel_items(){
        $array_instance = new ArrayAction();
        $cancel_item_instance = new UndeliveredCancelItem($this->assistant->crud->connection);
        $unit_instance = new Unit($this->assistant->crud->connection);
        $this->items_units = $unit_instance->get_multiple_item_units($this->item_ids);
        $sale_item_instance = new SaleItem($this->assistant->crud->connection);

        foreach ($this->items as $index => $item){
            $cancel_item_instance->document_id = $this->document_id;
            $cancel_item_instance->branch_item_id = $item['branch_item_id'];
            $cancel_item_instance->quantity = $item['quantity'];
            $cancel_item_instance->unit_id = $item['unit_id'];
            $cancel_item_instance->rate = $item['rate'];
            $cancel_item_instance->line_total = $item['line_total'];
            $cancel_item_instance->remarks = $item['remark'];

            $cancel_item_instance->flat_quantity = $unit_instance->item_unit_quantity($cancel_item_instance->quantity,$item['unit_id'],"default",$array_instance->query_in_array($this->items_units,array(
                "item_id" => $item['item_id']
            ),true
            ),$item['default_unit_id']);

            $cancel_item_instance->create();

            /// sale item canceled quantity update
            $sale_item_instance->item_canceled_increment($cancel_item_instance->flat_quantity,$item['branch_item_id'],$this->sale_document_id);

        }



    }

    public function generate_accounts(){
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();
        $accounts_manager_instance = new AccountsManager(null,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        $element_map_instance = new DocumentElementsInAccounts($this->assistant->crud->connection);
        $elements_map = $element_map_instance->get_element_maps($setting_instance->business_type_id,$this->document_type_option_id);

        $item_account_id = $element_map_instance->get_element_account_id(21,$elements_map);

        foreach ($this->items as $item){
            $accounts_manager_instance->add_registry($item_account_id,$this->receiver_id,$item['line_total'],"Undelivered cancel Sale item ".$item['name'],$item['branch_item_id']);
        }

        return $accounts_manager_instance->execute();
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
            $this->form_data_item_collection();
            $this->calculation();

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;
                $delivery_challan_instance = new DeliveryChallan($this->assistant->crud->connection);
                $document_instance = new Document($this->assistant->crud->connection);
                $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->branch_id,$this->receiver_id);
                $this->document_id = $document_info->document_id;

                /// save canceled information
                $this->create();

                $this->save_cancel_items();

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                /// save accounts entries
                $generate_accounts = $this->generate_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
                }

                $debugger_instance->add_property('delivery_status',$delivery_challan_instance->assign_delivered_status());

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            });
        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }


        return $debugger_instance;
    }

}