<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 1:28 PM
 */

class PurchaseDraftEdit
{
    public $model;
    public $assistant;

    use \App\Purchase\Model\PurchaseTrait;
    use \App\PurchaseCustomField\Model\PurchaseCustomFieldTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;
    use DocumentDuplicateItemRemover;

    public $document_type_option_id = 6;
    public $document_type_id = 2;
    public $table_name = "bill_draft_purchases";

    public $items = array();
    public $branch_item_ids = array();
    public $branch_items = array();
    public $item_ids = array();
    public $item_units = array();
    public $promotion_rules = array();
    public $receiver_id = "";
    public $purchases_coordinator_ids = array();
    public $edit_purchase_info;
    public $Purchase_person = "";
    public $settings;
    public $manufacture = 0;
    public $lc = 0;

    public function __construct($connection = null,$document_type_option_id=null)
    {
        if ($document_type_option_id){
            $this->document_type_option_id = $document_type_option_id;
        }

        $this->model = new App\PurchaseDraft\Model\PurchaseDraft();
        $this->assistant = new CommonAssistant($connection);
        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();
        $this->settings->update_required_document_property();
        $this->settings->set_manufacture_item_additional_field();
        $this->manufacture = $this->settings->is_manufacture_switch_on();

    }


    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'issue_date' => 'required|date',
            'receiver_id' => 'required',
            'customer_id' => 'required',
            'document_id' => 'required',
            'type_option' => 'required',
            'document_type' => 'required',
            'due_day' => 'integer|positive_number',
            'discount' => 'numeric|positive_number',
            'transport_cost' => 'numeric|positive_number',
            'labor_cost' => 'numeric|positive_number',

            //// Purchase items
            'branch_item_id' => 'array|required',
            "branch_item_id.*" => "required",
            "rate" => "array",
            "rate.*" => "required|numeric|positive_number",
            "quantity" => "array",
            "quantity.*" => "required|numeric|positive_number",

            "item_unit" => "array",
            "item_unit.*" => "required",

            "item_size" => "array",
            "item_size.*" => "required",
            "item_inventory_type" => "array",
            "item_inventory_type.*" => "required",
            
        ];

        if (!$this->settings->item_additional_fields['size']['active']){
            unset($rules['item_size']);
            unset($rules['item_size.*']);
        }
        if (!$this->manufacture){
            unset($rules['item_inventory_type']);
            unset($rules['item_inventory_type.*']);
        }
        if (!isset($_REQUEST['drop_shipping'])){
            unset($rules['customer_id']);
        }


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

    public function form_item_data_collection(){
        $id_information_instance = new IdInformation();
        $array_instance = new ArrayAction();
        $unit_instance = new Unit($this->assistant->crud->connection);
        $promotion_rule_instance = new PromotionRule($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $this->branch_item_ids = $_REQUEST['branch_item_id'] ?? array();

        $item_quantities = $_REQUEST['quantity'] ?? array();
        $item_units = $_REQUEST['item_unit'] ?? array();
        $item_rates = $_REQUEST['rate'] ?? array();
        $item_sizes = $_REQUEST['item_size'] ?? array();
        $item_inventory_types = $_REQUEST['item_inventory_type'] ?? array();
        $expire_dates = $_REQUEST['expire_date'] ?? array();

        $warranty_serials = $_REQUEST['warranty_serial'] ?? array();
        $warranty_serials_tags = $_REQUEST['warranty_serials'] ?? array();
        $warranty_days = $_REQUEST['warranty_day'] ?? array();

        $this->branch_items = $branch_item_instance->get_stocks($this->branch_item_ids,true);

        foreach ($this->branch_item_ids as $index => $branch_item_id){
            //filter branch item
            $filter = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if (!$filter){
                throw new Exception("Branch item not found");
            }

            $item = array(
                "branch_item_id" => $branch_item_id,
                "quantity" => $item_quantities[$index],
                "rate" => $item_rates[$index],
                "unit_id" => $item_units[$index],
                "branch_item_size_id" => $item_sizes[$index] ?? '',
                "branch_item_inventory_type_id" => $item_inventory_types[$index] ?? '',
                "combined_stock_id" => $item_inventory_types[$index] ?? '',
                "expire_date" => $expire_dates[$index] ?? '',
                "default_unit_id" => $filter['default_unit_id'],
                "name" => $filter['name'],
                "promotion_status" => $filter['promotion_status'],
                "promotion_category" => $filter['promotion_category'],
                "warranty_day" => $warranty_days[$index] ?? 0,
                "warranty_serial_ids" => array(),
                "warranty_serial" => '',
                "item_id" => $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"))
            ); /// flat quantity,line total,grand total,offer total etc added in calculation function

            if ($this->settings->item_warranty){
                $warranty_serial_instance = new ItemWarrantySerial($this->assistant->crud->connection);
                $warranty_serial_tags = $array_instance->remove_empty_elements(explode(",",$warranty_serials_tags[$index] ?? ''));


                if ($warranty_serial_tags and count($warranty_serial_tags) != $item_quantities[$index]){
                    throw new Exception("Serials and quantity must be equal of ".($index+1)." no. item");
                }
                elseif ((!$warranty_serial_tags and !($warranty_serials[$index] ?? '')) and $filter['warranty_switch']){
                    throw new Exception("Serial required of ".($index+1)." no. item");
                }

                if ($warranty_serial_tags){
                    $item['warranty_serial'] = join(",",$warranty_serial_tags);
                }
                elseif(($warranty_serials[$index] ?? '') and $item['quantity'] == 1){
                    $item['warranty_serial'] = $warranty_serials[$index] ?? '';
                }
                elseif(($warranty_serials[$index] ?? '') and $item['quantity'] !== 1){
                    throw new Exception("Quantity must be 1 when serial number available of ".($index+1)." no. item");
                }
            }

            $this->items[] = $item;

            $this->item_ids[] = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));
        }


        $this->item_units = $unit_instance->get_multiple_item_units($this->item_ids);
        $this->promotion_rules = $promotion_rule_instance->get_multiple_item_promotion_rules($this->item_ids);
    }
    public function calculation(){
        $number_instance = new NumberAction();

        $calculated_data = array(
            "grand_total" => 0,
            "actual_total" => 0,
            "total_purchase_price" => 0,
            "total_vat" => 0,
            "discount" => 0,
            "net_payable_amount" => 0,
            "total_bonus_amount" => 0,
            "round_amount" => 0,
        );

        foreach ($this->items as $index => $item){
            $line_calculation = $this->line_calculation($item);
            $calculated_data['actual_total'] += $line_calculation['line_total'];
            $calculated_data['grand_total'] += $line_calculation['grand_total'];
            $calculated_data['total_bonus_amount'] += $line_calculation['bonus_amount'];


            ///update item fields
            $this->items[$index]['flat_quantity'] = $line_calculation['flat_quantity'];
            $this->items[$index]['line_total'] = $line_calculation['line_total'];
            $this->items[$index]['grand_total'] = $line_calculation['grand_total'];
            $this->items[$index]['vat'] = $line_calculation['vat'];
            $this->items[$index]['bonus_id'] = $line_calculation['bonus_id'];
            $this->items[$index]['bonus_amount'] = $line_calculation['bonus_amount'];
            $this->items[$index]['bonus_quantity'] = $line_calculation['bonus_quantity'];


        }

        $this->grand_total = ($calculated_data['grand_total'] + $this->total_transport_cost + $this->total_labor_cost);
        $this->actual_total_price = $calculated_data['actual_total'];
        $this->flat_discount = $number_instance->percent_or_flat_amount($this->discount,$this->grand_total,$this->discount_type);

        $this->net_payable_amount = $this->grand_total - $this->flat_discount;
        $round_figure = $number_instance->round($this->net_payable_amount);
        $this->round_amount = $round_figure['round_amount'];
        $this->net_payable_amount = $round_figure['amount'];


        return $calculated_data;
    }

    public function line_calculation($item){
        $unit_instance = new Unit($this->assistant->crud->connection);
        $array_instance = new ArrayAction();
        $number_action = new NumberAction();
        $line_total_data = array(
            "line_total" => 0,
            "rate" => 0,
            "flat_rate" => 0,
            "quantity" => 0,
            "flat_quantity" => 0,
            "labor_cost" => 0,
            "commission" => 0,
            "vat" => 0,
            "grand_total" => 0,
            "discount" => 0,
            "name" => 0,
            "bonus_quantity" => 0,
            "bonus_amount" => 0,
            "bonus_id" => 0,
        );
        $line_total_data['rate'] = $item['rate'];
        $line_total_data['quantity'] = $item['quantity'];
        $line_total_data['flat_quantity'] = $unit_instance->item_unit_quantity($item['quantity'],$item['unit_id'],"default",
            $array_instance->query_in_array($this->item_units,array(
                "item_id" => $item['item_id']
            ),true),
            $item['default_unit_id']
        );

        $line_total_data['flat_rate'] = $unit_instance->item_unit_price($item['rate'],$item['unit_id'],"default",
            $array_instance->query_in_array($this->item_units,array(
                "item_id" => $item['item_id']
            ),true),
            $item['default_unit_id']
        );

        $line_total_data['line_total'] = $number_action->amount($line_total_data['rate'] * $line_total_data['quantity']);


        $line_total_data['grand_total'] = $line_total_data['line_total'];



        return $line_total_data;
    }


    public function form_data_collection(){
        $this->duplication_remove_of_request_items();
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        $this->due_day = $_REQUEST['due_day'] ?? $this->due_day;
        $this->due_day = empty($this->due_day) ? 0 : $this->due_day;
        $this->receiver_id = $_REQUEST['receiver_id'] ?? $this->receiver_id;
        $this->Purchase_person = $_REQUEST['Purchase_person'] ?? $this->Purchase_person;
        
        $this->discount = $_REQUEST['discount'] ?? $this->discount;
        $this->discount = empty($this->discount) ? 0 : $this->discount;
        $this->discount_type = $_REQUEST['discount_type'] ?? $this->discount_type;

        $this->vat = empty($this->vat) ? 0 : $this->vat;

        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->memo_number = $_REQUEST['memo_number'] ?? $this->memo_number;
        $this->purchases_coordinator_ids = $_REQUEST['coordinator'] ?? $this->purchases_coordinator_ids;
        $this->total_labor_cost = $_REQUEST['labor_cost'] ?? $this->total_labor_cost;
        $this->total_labor_cost = empty($this->total_labor_cost) ? 0 : $this->total_labor_cost;
        $this->total_transport_cost = $_REQUEST['transport_cost'] ?? $this->total_transport_cost;
        $this->total_transport_cost = empty($this->total_transport_cost) ? 0 : $this->total_transport_cost;


        $this->ind_number = $_REQUEST['ind_number'] ?? $this->ind_number;
        $this->ind_date = $_REQUEST['ind_date'] ?? $this->ind_date;
        $this->lc_number = $_REQUEST['lc_number'] ?? $this->lc_number;
        $this->lc_date = $_REQUEST['lc_date'] ?? $this->lc_date;

        $this->exchange_currency = $_REQUEST['exchange_currency'] ?? $this->exchange_currency;
        $this->exchange_rate = $_REQUEST['exchange_rate'] ?? $this->exchange_rate;
        $this->exchange_rate = !$this->exchange_rate ? 0 : $this->exchange_rate;
        $this->exchange_currency = !$this->exchange_currency ? '$' : $this->exchange_currency;

        $this->lc = $_REQUEST['lc'] ?? $this->lc;
        if (!$this->lc){
            $this->ind_number = "";
            $this->ind_date = "";
            $this->lc_number = "";
            $this->lc_date = "";
            $this->exchange_currency = "";
            $this->exchange_rate = "";
        }

        $this->cnf_cost = $_REQUEST['cnf_cost'] ?? $this->cnf_cost;
        $this->customs_duty_cost = $_REQUEST['customs_duty_cost'] ?? $this->customs_duty_cost;
        $this->air_freight_cost = $_REQUEST['air_freight_cost'] ?? $this->air_freight_cost;
        $this->lc_charge = $_REQUEST['lc_charge'] ?? $this->lc_charge;
        $this->lc_value = $_REQUEST['lc_value'] ?? $this->lc_value;
        $this->international_transport_cost = $_REQUEST['international_transport_cost'] ?? $this->international_transport_cost;
        $this->international_warehouse_cost = $_REQUEST['international_warehouse_cost'] ?? $this->international_warehouse_cost;
        $this->local_transport_cost = $_REQUEST['local_transport_cost'] ?? $this->local_transport_cost;
        $this->local_office_cost = $_REQUEST['local_office_cost'] ?? $this->local_office_cost;
        $this->local_labor_cost = $_REQUEST['local_labor_cost'] ?? $this->local_labor_cost;
        $this->other_cost = $_REQUEST['other_cost'] ?? $this->other_cost;

        //// default value 0 assign
        foreach (array("cnf_cost"
                 ,"customs_duty_cost"
                 ,"air_freight_cost"
                 ,"lc_charge"
                 ,"lc_value"
                 ,"international_transport_cost"
                 ,"international_warehouse_cost"
                 ,"local_transport_cost"
                 ,"local_office_cost"
                 ,"local_labor_cost"
                 ,"other_cost"
                 ) as $key){

            if (!$this->$key){
                $this->$key = 0;
            }
        }

        $this->customer_id = $_REQUEST['customer_id'] ?? $this->customer_id;
        if (!isset($_REQUEST['drop_shipping'])){
            $this->customer_id = "";
        }

        return true;
    }

    public function save_purchase_draft_items(){
        $Purchase_draft_item_instance = new PurchaseDraftItem($this->assistant->crud->connection);
        foreach ($this->items as $item){
            $Purchase_draft_item_instance->branch_item_id = $item['branch_item_id'];
            $Purchase_draft_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $Purchase_draft_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $Purchase_draft_item_instance->combined_stock_id = $item['combined_stock_id'];
            $Purchase_draft_item_instance->quantity = $item['quantity'];
            $Purchase_draft_item_instance->flat_quantity = $item['flat_quantity'];
            $Purchase_draft_item_instance->rate = $item['rate'];
            $Purchase_draft_item_instance->line_total = $item['line_total'];
            $Purchase_draft_item_instance->grand_line_total = $item['grand_total'];
            $Purchase_draft_item_instance->unit_id = $item['unit_id'];
            $Purchase_draft_item_instance->document_id = $this->document_id;
            $Purchase_draft_item_instance->vat_type = 'flat';
            $Purchase_draft_item_instance->expire_date = $item['expire_date'];
            $Purchase_draft_item_instance->batch = $this->batch;
            $Purchase_draft_item_instance->warranty_serial = $item['warranty_serial'];
            $Purchase_draft_item_instance->warranty_day = $item['warranty_day'];

            $Purchase_draft_item_instance->create();
        }
        return true;
    }
    public function save_coordinators(){
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        foreach ($this->purchases_coordinator_ids as $coordinator_id){
            $coordinator_instance->document_id = $this->document_id;
            $coordinator_instance->coordinator = $coordinator_id;
            $coordinator_instance->create();
        }
    }
    public function save_custom_fields(){
        $custom_field_instance = new PurchaseDraftCustomField($this->assistant->crud->connection);
        $custom_field_instance->ctn_number = $_REQUEST['ctn_number'] ?? '';
        $custom_field_instance->shipping_mark = $_REQUEST['shipping_mark'] ?? '';
        $custom_field_instance->weight = $_REQUEST['weight'] ?? '';
        $custom_field_instance->cmb = $_REQUEST['cmb'] ?? '';
        $custom_field_instance->tracking_number = $_REQUEST['tracking_number'] ?? '';
        $custom_field_instance->document_id = $this->document_id;
        $custom_field_instance->cnf_cost = $this->cnf_cost;
        $custom_field_instance->customs_duty_cost = $this->customs_duty_cost;
        $custom_field_instance->air_freight_cost = $this->air_freight_cost;
        $custom_field_instance->lc_charge = $this->lc_charge;
        $custom_field_instance->lc_value = $this->lc_value;
        $custom_field_instance->international_transport_cost = $this->international_transport_cost;
        $custom_field_instance->international_warehouse_cost = $this->international_warehouse_cost;
        $custom_field_instance->local_transport_cost = $this->local_transport_cost;
        $custom_field_instance->local_office_cost = $this->local_office_cost;
        $custom_field_instance->local_labor_cost = $this->local_labor_cost;
        $custom_field_instance->other_cost = $this->other_cost;
        $custom_field_instance->create();

    }

    public function edit_custom_fields(){
        return $this->assistant->crud->modifier("bill_draft_purchase_custom_fields","where document_id = :document_id",array(
            "updates" => array(
                "ctn_number" => $_REQUEST['ctn_number'] ?? '',
                "shipping_mark" => $_REQUEST['shipping_mark'] ?? '',
                "weight" => $_REQUEST['weight'] ?? '',
                "cmb" => $_REQUEST['cmb'] ?? '',
                "tracking_number" => $_REQUEST['tracking_number'] ?? '',
            ),
            "condition_data" => array(
                ":document_id" => $this->document_id
            )
        ));
    }

    public function edit_drop_shipping_custom_fields(){
        return $this->assistant->crud->modifier("bill_draft_purchase_custom_fields","where document_id = :document_id",array(
            "updates" => array(
                "cnf_cost" => $this->cnf_cost,
                "customs_duty_cost" => $this->customs_duty_cost,
                "air_freight_cost" => $this->air_freight_cost,
                "lc_charge" => $this->lc_charge,
                "lc_value" => $this->lc_value,
                "international_transport_cost" => $this->international_transport_cost,
                "international_warehouse_cost" => $this->international_warehouse_cost,
                "local_transport_cost" => $this->local_transport_cost,
                "local_office_cost" => $this->local_office_cost,
                "local_labor_cost" => $this->local_labor_cost,
                "other_cost" => $this->other_cost,
            ),
            "condition_data" => array(
                ":document_id" => $this->document_id
            )
        ));
    }



    public function edit_self(){
        return $this->assistant->crud->modifier("bill_draft_purchases","where document_id = :document_id",array(
            "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this),
            "condition_data" => array(
                ":document_id" => $this->document_id
            )
        ));
    }

    public function edit(){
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
            $this->form_item_data_collection();

            $this->calculation();

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;

                /// save draft Purchase information
                $this->edit_self();

                if ($this->settings->purchase_tracking_report and (
                        $_REQUEST['ctn_number']
                        or $_REQUEST['shipping_mark']
                        or $_REQUEST['cmb']
                        or $_REQUEST['weight']
                        or $_REQUEST['tracking_number']
                    ) ){

                    if ((new PurchaseDraftCustomField($this->assistant->crud->connection))->get_purchase_custom_fields($this->document_id)){
                        $this->edit_custom_fields();
                    }
                    else{
                        $this->save_custom_fields();
                    }

                }

                if ($this->settings->drop_shipping and $this->customer_id){

                    if ((new PurchaseDraftCustomField($this->assistant->crud->connection))->get_purchase_custom_fields($this->document_id)){
                        $this->edit_drop_shipping_custom_fields();
                    }
                    else{
                        $this->save_custom_fields();
                    }

                }


                //remove before items
                $this->remove_before_items();

                //save invoice items information
                $this->save_purchase_draft_items();

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }
                /// remove before coordinator
                $this->remove_coordinators();
                // save coordinators record
                $this->save_coordinators();

                $this->save_activity($this->document_id,"edit");
                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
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

    public function remove_coordinators(){
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        return $coordinator_instance->remove_coordinators($this->document_id);
    }
    public function remove_before_items(){
        $purchase_draft_instance = new PurchaseDraftItem($this->assistant->crud->connection);
        return $purchase_draft_instance->remove_draft_purchase_items($this->document_id);

    }


}