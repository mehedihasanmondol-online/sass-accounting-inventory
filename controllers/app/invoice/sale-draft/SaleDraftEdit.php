<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 1:28 PM
 */

class SaleDraftEdit
{
    public $model;
    public $assistant;

    use \App\Sale\Model\SaleTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;
    use DocumentDuplicateItemRemover;

    public $document_type_option_id = 21;
    public $document_type_id = 1;
    public $table_name = "invoice_draft_sales";

    public $items = array();
    public $branch_item_ids = array();
    public $branch_items = array();
    public $item_ids = array();
    public $item_units = array();
    public $promotion_rules = array();
    public $receiver_id = "";
    public $sales_coordinator_ids = array();
    public $edit_sale_info;
    public $sale_person = "";
    public $settings;
    public $manufacture = 0;
    public $services = array();
    public $service_ids = array();

    public function __construct($connection = null)
    {
        $this->model = new App\SaleDraft\Model\SaleDraft();
        $this->assistant = new CommonAssistant($connection);
        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();
        $this->settings->update_required_document_property();
        $this->manufacture = $this->settings->is_manufacture_switch_on();

    }


    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'issue_date' => 'required|date',
            'receiver_id' => 'required',
            'document_id' => 'required',
            'type_option' => 'required',
            'document_type' => 'required',
            'due_day' => 'integer|positive_number',
            'discount' => 'numeric|positive_number',
            'transport_cost' => 'numeric|positive_number',
            'labor_cost' => 'numeric|positive_number',
            
        ];

        if ($this->settings->service['active']){
            $branch_item_ids = $_REQUEST['branch_item_id'] ?? array();
            $service_ids = $_REQUEST['service_id'] ?? array();
            if ($branch_item_ids){
                $rules = array_merge($rules,array(
                    //// sale items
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
                ));
            }

            if($service_ids){
                $rules = array_merge($rules,array(
                    //// sale services
                    "service_id" => "array",
                    "service_id.*" => "required",
                    "cost" => "array",
                    "cost.*" => "required|numeric|positive_number",

                ));
            }

            if (!$branch_item_ids and !$service_ids){
                throw new Exception("At least 1 Item or Service required");
            }


        }
        else{
            $rules = array_merge($rules,array(
                //// sale items
                'branch_item_id' => 'array|required',
                "branch_item_id.*" => "required",
                "rate" => "array",
                "rate.*" => "required|numeric|positive_number",
                "quantity" => "array",
                "quantity.*" => "required|numeric|positive_number",
                "cost.*" => "required|numeric|positive_number",

                "item_unit" => "array",
                "item_unit.*" => "required",

                "item_size" => "array",
                "item_size.*" => "required",

                "item_inventory_type" => "array",
                "item_inventory_type.*" => "required",
            ));
        }


        if (!$this->settings->item_additional_fields['size']['active']){
            unset($rules['item_size']);
            unset($rules['item_size.*']);
        }
        if (!$this->manufacture){
            unset($rules['item_inventory_type']);
            unset($rules['item_inventory_type.*']);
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
        $set_ids = $_REQUEST['set_id'] ?? array();
        $parts_numbers = $_REQUEST['part_number'] ?? array();
        $item_masks = $_REQUEST['item_mask'] ?? array();
        $shipment_item_row_ids = $_REQUEST['shipment_item_row_id'] ?? array();

        $this->branch_items = $branch_item_instance->get_stocks($this->branch_item_ids,true);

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
                "quantity" => $item_quantities[$index],
                "rate" => $item_rates[$index],
                "unit_id" => $item_units[$index],
                "branch_item_size_id" => $item_sizes[$index] ?? '',
                "branch_item_inventory_type_id" => $item_inventory_types[$index] ?? '',
                "shipment_item_row_id" => $shipment_item_row_ids[$index] ?? '',
                "set_id" => $set_ids[$index] ?? 0,
                "parts_number" => $parts_numbers[$index] ?? '',
                "item_mask" => $item_masks[$index] ?? '',
                "combined_stock_id" => '',
                "default_unit_id" => $filter['default_unit_id'],
                "name" => $filter['name'],
                "promotion_status" => $filter['promotion_status'],
                "promotion_category" => $filter['promotion_category'],
                "item_id" => $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"))
            ); /// flat quantity,line total,grand total,offer total etc added in calculation function

            $this->item_ids[] = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));
        }


        $this->item_units = $unit_instance->get_multiple_item_units($this->item_ids);
        $this->promotion_rules = $promotion_rule_instance->get_multiple_item_promotion_rules($this->item_ids);
    }
    public function form_service_data_collection(){
        $array_instance = new ArrayAction();
        $this->service_ids = $_REQUEST['service_id'] ?? array();
        $costs = $_REQUEST['cost'] ?? array();

        $services = (new Service($this->assistant->crud->connection))->get_multiple_item_services($this->service_ids);
        foreach ($this->service_ids as $index => $service_id){

            $service = $array_instance->query_in_array($services,array(
                "id" => $service_id
            ));
            $name = $service['name'] ?? '';
            if (!$name){
                throw new Exception("Service info not found sl. ".($index + 1));
            }
            $this->services[] = array(
                "service_id" => $service_id,
                "cost" => $costs[$index],
                "name" => $name,

            );

        }



    }

    public function calculation(){
        $number_instance = new NumberAction();

        $calculated_data = array(
            "grand_total" => 0,
            "actual_total" => 0,
            "service_total" => 0,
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

        if ($this->settings->service['active']){
            foreach ($this->services as $service){
                $calculated_data['grand_total'] += $service['cost'];
                $calculated_data['service_total'] += $service['cost'];
            }
        }

        $this->grand_total = ($calculated_data['grand_total'] + $this->total_transport_cost + $this->total_labor_cost) - $calculated_data['total_bonus_amount'];
        $this->actual_total_price = $calculated_data['actual_total'];
        $this->bonus_total = $calculated_data['total_bonus_amount'];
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


        $bonus_calculation = $this->item_bonus_calculation(array_merge($item,array(
            "flat_quantity" => $line_total_data['flat_quantity'],
            "flat_rate" => $line_total_data['flat_rate'],
            "rate" => $line_total_data['rate']
        )));

        $line_total_data['bonus_id'] = $bonus_calculation['bonus_id'];
        $line_total_data['bonus_quantity'] = $bonus_calculation['bonus_quantity'];
        $line_total_data['bonus_amount'] = $bonus_calculation['bonus_amount'];
        if ($bonus_calculation['bonus_quantity']){
            $line_total_data['line_total'] += $bonus_calculation['bonus_amount'];
        }

        $line_total_data['grand_total'] = $line_total_data['line_total'];



        return $line_total_data;
    }

    public function item_bonus_calculation($item){
        $result = array(
            'bonus_id' => 0,
            'bonus_quantity' => 0,
            'bonus_amount' => 0,
        );
        $array_instance = new ArrayAction();
        $number_instance = new NumberAction();
        /// bonus calculation
        if ($item['promotion_status']){
            $rule_of_bonus = array();

            $item_bonus_rules = $array_instance->query_in_array($this->promotion_rules,array(
                "item_id" => $item['item_id']
            ),true);

            if ($item_bonus_rules){
                if ($item['promotion_category'] == "manual"){
                    $item_bonus_rules = $array_instance->aasort_by_order($item_bonus_rules,"sale_quantity","desc");

                    foreach ($item_bonus_rules as $rule){
                        if ($rule['sale_quantity'] <= $item['flat_quantity']){
                            $rule_of_bonus = $rule;
                            break;
                        }
                    }
                }
                else{
                    $rule_of_bonus = $item_bonus_rules[0];
                }
            }
            if ($rule_of_bonus){
                $result['bonus_id'] = $rule_of_bonus['id'];

                if ($rule_of_bonus['bonus_category'] == "ratio"){
                    $number_of_stage = 0;
                    $depend_on_amount = $rule_of_bonus['sale_quantity'];
                    $bonus_type = $rule_of_bonus['bonus_type'];

                    if ($number_instance->is_divisional($item['flat_quantity'],$depend_on_amount)){
                        $number_of_stage = floor($item['flat_quantity'] / $depend_on_amount);
                    }

                    if ($bonus_type == "quantity"){

                        $result['bonus_quantity'] = $number_of_stage * $rule_of_bonus['amount'];
                        $result['bonus_amount'] = $result['bonus_quantity'] * $item['flat_rate'];
                    }
                    else{
                        $result['bonus_amount'] = $number_of_stage * $rule_of_bonus['amount'];
                    }

                }
                else{
                    $bonus_type = $rule_of_bonus['bonus_type'];

                    if ($bonus_type == "quantity"){
                        $result['bonus_quantity'] = $rule_of_bonus['amount'];
                        $result['bonus_amount'] = $result['bonus_quantity'] * $item['flat_rate'];
                    }
                    else{
                        $result['bonus_amount'] = $rule_of_bonus['amount'];
                    }
                }
            }

        }
        return $result;
    }

    public function form_data_collection(){
        $this->duplication_remove_of_request_items();
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;

        $this->due_day = $_REQUEST['due_day'] ?? $this->due_day;
        $this->due_day = empty($this->due_day) ? 0 : $this->due_day;

        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        $this->due_day = $_REQUEST['due_day'] ?? $this->due_day;
        $this->due_day = empty($this->due_day) ? 0 : $this->due_day;
        $this->receiver_id = $_REQUEST['receiver_id'] ?? $this->receiver_id;
        $this->sale_person = $_REQUEST['sale_person'] ?? $this->sale_person;
        $this->shipment_id = $_REQUEST['shipment_id'] ?? $this->shipment_id;
        $this->discount = $_REQUEST['discount'] ?? $this->discount;
        $this->discount = empty($this->discount) ? 0 : $this->discount;
        $this->discount_type = $_REQUEST['discount_type'] ?? $this->discount_type;
        
        $this->vat = $_REQUEST['vat'] ?? $this->vat;
        $this->vat = empty($this->vat) ? 0 : $this->vat;
        $this->vat_type = $_REQUEST['vat_type'] ?? $this->vat_type;
        
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->other_note = $_REQUEST['other_note'] ?? $this->other_note;
        $this->terms_note = $_REQUEST['terms_note'] ?? $this->terms_note;
        $this->conversion_rate = $_REQUEST['conversion_rate'] ?? $this->conversion_rate;
        $this->memo_number = $_REQUEST['memo_number'] ?? $this->memo_number;
        $this->po_number = $_REQUEST['po_number'] ?? $this->po_number;
        $this->sales_coordinator_ids = $_REQUEST['coordinator'] ?? $this->sales_coordinator_ids;
        $this->total_labor_cost = $_REQUEST['labor_cost'] ?? $this->total_labor_cost;
        $this->total_labor_cost = empty($this->total_labor_cost) ? 0 : $this->total_labor_cost;
        $this->total_transport_cost = $_REQUEST['transport_cost'] ?? $this->total_transport_cost;
        $this->total_transport_cost = empty($this->total_transport_cost) ? 0 : $this->total_transport_cost;
        $this->deliverable = 1;

        if (!$this->due_day){
            $this->due_day = 0;
        }
        $this->due_date = $this->assistant->time->due_date($this->issue_date,$this->due_day);
        $this->notify_date = $this->due_date;



        return true;
    }

    public function save_sale_draft_items(){
        $sale_draft_item_instance = new SaleDraftItem($this->assistant->crud->connection);
        foreach ($this->items as $item){
            $sale_draft_item_instance->branch_item_id = $item['branch_item_id'];
            $sale_draft_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $sale_draft_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $sale_draft_item_instance->combined_stock_id = $item['combined_stock_id'];
            $sale_draft_item_instance->quantity = $item['quantity'];
            $sale_draft_item_instance->flat_quantity = $item['flat_quantity'];
            $sale_draft_item_instance->rate = $item['rate'];
            $sale_draft_item_instance->line_total = $item['line_total'];
            $sale_draft_item_instance->grand_line_total = $item['grand_total'];
            $sale_draft_item_instance->bonus_id = $item['bonus_id'];
            $sale_draft_item_instance->bonus_amount = $item['bonus_amount'];
            $sale_draft_item_instance->bonus_quantity = $item['bonus_quantity'];
            $sale_draft_item_instance->unit_id = $item['unit_id'];
            $sale_draft_item_instance->document_id = $this->document_id;
            $sale_draft_item_instance->vat_type = 'flat';

            $sale_draft_item_instance->set_id = $item['set_id'];
            $sale_draft_item_instance->parts_number = $item['parts_number'];
            $sale_draft_item_instance->item_mask = $item['item_mask'];
            $sale_draft_item_instance->shipment_item_row_id = $item['shipment_item_row_id'];
            if (isset($_REQUEST['item_set_quantity'][$item['set_id']])){
                $sale_draft_item_instance->set_quantity = $_REQUEST['item_set_quantity'][$item['set_id']];
            }

            $sale_draft_item_instance->create();
        }
        return true;
    }
    public function save_sale_services(){
        $sale_service_instance = new SaleDraftService($this->assistant->crud->connection);
        foreach ($this->services as $item){
            $sale_service_instance->document_id = $this->document_id;
            $sale_service_instance->service_id = $item['service_id'];
            $sale_service_instance->cost = $item['cost'];
            $sale_service_instance->create();
        }
        return true;
    }
    public function save_coordinators(){
        $coordinator_instance = new Coordinator($this->assistant->crud->connection);
        foreach ($this->sales_coordinator_ids as $coordinator_id){
            $coordinator_instance->document_id = $this->document_id;
            $coordinator_instance->coordinator = $coordinator_id;
            $coordinator_instance->create();
        }
    }
    public function edit_sale_person(){
        $sale_record_instance = new SaleRecord($this->assistant->crud->connection);

        $sale_record_instance->user_id = $this->sale_person;
        $sale_record_instance->document_id = $this->document_id;
        $sale_record_instance->update_properties($this->document_id);
        $sale_record_instance->update();
    }

    public function edit_self(){
        return $this->assistant->crud->modifier("invoice_draft_sales","where document_id = :document_id",array(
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
            if ($this->settings->service['active']){
                $this->form_service_data_collection();
            }

            $this->calculation();

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;

                /// save draft sale information
                $this->edit_self();
                (new Document($this->assistant->crud->connection))->update_receiver_id($this->document_id,$this->receiver_id);


                //remove before items
                $this->remove_before_items();
                //save invoice items information
                $this->save_sale_draft_items();

                if ($this->settings->service['active']){
                    //remove before services
                    $this->remove_before_services();

                    $this->save_sale_services();
                }

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }
                /// remove before coordinator
                $this->remove_coordinators();
                // save coordinators record
                $this->save_coordinators();
                // sale person save
                $this->edit_sale_person();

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
        $sale_draft_instance = new SaleDraftItem($this->assistant->crud->connection);
        return $sale_draft_instance->remove_draft_sale_items($this->document_id);

    }

    public function remove_before_services(){
        $sale_draft_instance = new SaleDraftService($this->assistant->crud->connection);
        return $sale_draft_instance->remove_draft_sale_services($this->document_id);

    }



}