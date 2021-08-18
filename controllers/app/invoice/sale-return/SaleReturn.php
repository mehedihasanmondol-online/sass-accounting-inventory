<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/18/2021
 * Time: 4:10 PM
 */

class SaleReturn
{
    public $model;
    public $assistant;

    use \App\SaleReturn\Model\SaleReturnTrait;
    use SupportImageActionTrait;

    public $document_type_option_id = 2;
    public $document_type_id = 1;
    public $document_id = '';
    public $branch_id = "";
    public $receiver_id = "";

    public $items = array();
    public $branch_items = array();
    public $items_units = array();
    public $item_ids = array();
    public $branch_item_ids = array();
    public $challan_ids = array();


    public function __construct($connection = null)
    {
        $this->model = new App\SaleReturn\Model\SaleReturn();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        //save return
        $this->assistant->crud->creator("invoice_sale_returns",$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'issue_date' => 'required|date',
            'receiver_id' => 'required',

            //// return items
            'branch_item_id' => 'array|required',
            "branch_item_id.*" => "required",
            'challan_id' => 'array|required',
            "challan_id.*" => "required",

            "rate" => "array",
            "rate.*" => "required|numeric|positive_number",
            "quantity" => "array",
            "quantity.*" => "required|numeric|positive_number",

            "item_unit" => "array",
            "item_unit.*" => "required",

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
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $this->branch_item_ids = $_REQUEST['branch_item_id'] ?? $this->branch_item_ids;
        $this->challan_ids = $_REQUEST['challan_id'] ?? $this->challan_ids;
        $this->receiver_id = $_REQUEST['receiver_id'] ?? $this->receiver_id;
        $this->policy_reduce = $_REQUEST['policy_reduce'] ?? $this->policy_reduce;
        $this->policy_reduce = empty($this->policy_reduce) ? 0 : $this->policy_reduce;
        $this->branch_id = $this->assistant->client->logged_branch_id();

        return true;
    }

    public function line_calculation($item){
        $unit_instance = new Unit($this->assistant->crud->connection);
        $array_instance = new ArrayAction();
        $number_action = new NumberAction();
        $line_total_data = array(
            "line_total" => 0,
            "rate" => 0,
            "quantity" => 0,
            "flat_quantity" => 0,
            "grand_total" => 0,
            "name" => 0,
        );
        $line_total_data['rate'] = $item['rate'];
        $line_total_data['quantity'] = $item['quantity'];
        $line_total_data['flat_quantity'] = $unit_instance->item_unit_quantity($item['quantity'],$item['unit_id'],"default",
            $array_instance->query_in_array($this->item_units,array(
                "item_id" => $item['item_id']
            ),true),
            $item['default_unit_id']
        );

        $line_total_data['line_total'] = $number_action->amount($line_total_data['rate'] * $line_total_data['quantity']);
        return $line_total_data;
    }
    public function calculation(){
        $number_instance = new NumberAction();

        $calculated_data = array(
            "grand_total" => 0,
            "net_payable_amount" => 0,
            "round_amount" => 0,
            "total_policy_reduce" => 0,
        );

        foreach ($this->items as $index => $item){
            $line_calculation = $this->line_calculation($item);
            $calculated_data['grand_total'] += $line_calculation['line_total'];
            ///update item fields
            $this->items[$index]['flat_quantity'] = $line_calculation['flat_quantity'];
            $this->items[$index]['line_total'] = $line_calculation['line_total'];
        }

        $this->total_policy_reduce = $this->assistant->number->amount(($calculated_data['grand_total'] * $this->policy_reduce) / 100);
        $this->grand_total = $calculated_data['grand_total'];

        $this->net_payable_amount = $this->grand_total - $this->total_policy_reduce;
        $round_figure = $number_instance->round($this->net_payable_amount);
        $this->round_amount = $round_figure['round_amount'];
        $this->net_payable_amount = $round_figure['amount'];

        return $calculated_data;
    }
    public function form_item_data_collection(){
        $id_information_instance = new IdInformation();
        $array_instance = new ArrayAction();
        $unit_instance = new Unit($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $this->branch_item_ids = $_REQUEST['branch_item_id'] ?? array();

        $item_quantities = $_REQUEST['quantity'] ?? array();
        $item_units = $_REQUEST['item_unit'] ?? array();
        $item_rates = $_REQUEST['rate'] ?? array();
        $challan_ids = $_REQUEST['challan_id'] ?? array();

        $this->branch_items = $branch_item_instance->get_stocks($this->branch_item_ids);

        foreach ($this->branch_item_ids as $index => $branch_item_id){
            //filter branch item
            $filter = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if (!$filter){
                throw new Exception("Branch item not found");
            }


            $this->items[] = array(
                "branch_item_id" => $branch_item_id,
                "challan_id" => $challan_ids[$index],
                "quantity" => $item_quantities[$index],
                "rate" => $item_rates[$index],
                "unit_id" => $item_units[$index],
                "default_unit_id" => $filter['default_unit_id'],
                "name" => $filter['name'],
                "item_id" => $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"))
            ); /// flat quantity,line total,grand total,offer total etc added in calculation and item validation  function

            $this->item_ids[] = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));
        }


        $this->items_units = $unit_instance->get_multiple_item_units($this->item_ids);
    }

    /// after calculation
    public function item_data_validation(){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $challan_item_instance = new DeliveryChallanItem($this->assistant->crud->connection);
        $returnable_items = $challan_item_instance->get_returnable_items($this->receiver_id,$this->branch_item_ids,$this->challan_ids);
        foreach ($this->items as $index => $item){
            $branch_item = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $item['branch_item_id']
            ));
            if ($branch_item){
                if ($branch_item['stock'] < $item['flat_quantity']){
                    $debugger->add_message("Stock out of ".$item['name']);
                }
            }
            $returnable = $array_instance->query_in_array($returnable_items,array(
                "branch_item_id" => $item['branch_item_id'],
                "document_id" => $item['challan_id'],
            ));
            if ($returnable){
                $this->items[$index]['sale_document_id'] = $returnable['sale_document_id'];
                if ($returnable['selected_unit_adjustable_quantity'] < $item['quantity'] ){
                    $debugger->add_message("Too more adjustment of ".$item['name']);
                }
            }
            else{
                $debugger->add_error($item['name']." not found");
            }
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }
        return $debugger;
    }

    public function save_return_items(){
        $sale_return_item_instance = new SaleReturnItem($this->assistant->crud->connection);
        $challan_item_instance =new DeliveryChallanItem($this->assistant->crud->connection);
        $sale_item_instance = new SaleItem($this->assistant->crud->connection);
        foreach ($this->items as $item){
            $sale_return_item_instance->branch_item_id = $item['branch_item_id'];
            $sale_return_item_instance->document_id = $this->document_id;
            $sale_return_item_instance->rate = $item['rate'];
            $sale_return_item_instance->quantity = $item['quantity'];
            $sale_return_item_instance->flat_quantity = $item['flat_quantity'];
            $sale_return_item_instance->unit_id = $item['unit_id'];
            $sale_return_item_instance->line_total = $item['line_total'];
            $sale_return_item_instance->create();

            /// return quantity increment in sale items,challan item
            $challan_item_instance->item_return_increment($this->assistant->number->amount($item['flat_quantity']),$item['branch_item_id'],$item['challan_id']);
            $sale_item_instance->item_return_increment($this->assistant->number->amount($item['flat_quantity']),$item['branch_item_id'],$item['sale_document_id']);
        }
    }

    public function generate_financial_accounts(){
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();
        $accounts_manager_instance = new AccountsManager(null,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        $element_map_instance = new DocumentElementsInAccounts($this->assistant->crud->connection);
        $elements_map = $element_map_instance->get_element_maps($setting_instance->business_type_id,$this->document_type_option_id);

        $item_account_id = $element_map_instance->get_element_account_id(8,$elements_map);
        $policy_reduce_account_id = $element_map_instance->get_element_account_id(10,$elements_map);
        $round_account_id = $element_map_instance->get_element_account_id(12,$elements_map);

        foreach ($this->items as $item){
            $accounts_manager_instance->add_registry($item_account_id,$this->receiver_id,$item['line_total'],"Return item ".$item['name'],$item['branch_item_id']);
        }
        $accounts_manager_instance->add_registry($policy_reduce_account_id,$this->receiver_id,$this->total_policy_reduce,"Return policy reduce ");
        $accounts_manager_instance->add_registry($round_account_id,$this->receiver_id,$this->round_amount,"Return round amount ");

        return $accounts_manager_instance->execute();
    }

    public function generate_stock_accounts(){
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();
        $accounts_manager_instance = new AccountsManager(null,$this->document_id,$setting_instance->stock_business_type_id,$this->branch_id,$this->document_type_option_id);
        $element_map_instance = new DocumentElementsInAccounts($this->assistant->crud->connection);
        $elements_map = $element_map_instance->get_element_maps($setting_instance->stock_business_type_id,$this->document_type_option_id);

        $stock_item_account_id = $element_map_instance->get_element_account_id(9,$elements_map);

        foreach ($this->items as $item){
            $accounts_manager_instance->add_registry($stock_item_account_id,$item['branch_item_id'],$item['flat_quantity'],"Return item ".$item['name'],$item['branch_item_id']);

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
            $this->form_item_data_collection();
            $this->calculation();
            $item_validation = $this->item_data_validation();
            if (!$item_validation->status){
                $debugger_instance->merge_issues_from_other($item_validation);
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;

                $document_instance = new Document($this->assistant->crud->connection);
                $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->branch_id,$this->receiver_id);
                $this->document_id = $document_info->document_id;

                /// save return information
                $this->create();

                //save return items information
                $this->save_return_items();

                /// save accounts entries
                $generate_accounts = $this->generate_financial_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
                }
                $generate_accounts = $this->generate_stock_accounts();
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
        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }


        return $debugger_instance;
    }



}