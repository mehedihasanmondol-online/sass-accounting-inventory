<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/13/2021
 * Time: 9:54 PM
 */

class RawToFinishGoods
{
    public $model;
    public $assistant;

    use \App\RawToFinishGoods\Model\RawToFinishGoodsTrait;
    use SupportImageActionTrait;
    use ActivityActionTrait;
    use DocumentDuplicateItemRemover;

    public $document_type_option_id = 14;
    public $document_type_id = 4;

    public $table_name = "manufacture_raw_to_finish_goods";
    public $new_item_table_name = "manufacture_raw_to_finish_goods_items";
    public $material_item_table_name = "manufacture_raw_to_finish_goods_material_items";

    public $items = array();
    public $new_items = array();
    public $material_items = array();
    public $branch_item_ids = array();
    public $branch_items = array();
    public $item_ids = array();
    public $item_units = array();
    public $receiver_id = "";
    public $edit_finish_goods_info;
    public $branch_id = '';
    public $settings;
    public $manufacture = 0;
    public $template_id = 0;
    public $set_number = 0;

    public function __construct($connection = null)
    {
        $this->model = new App\RawToFinishGoods\Model\RawToFinishGoods();
        $this->assistant = new CommonAssistant($connection);
        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();
        $this->settings->update_required_document_property();
        $this->settings->set_manufacture_item_additional_field();
        $this->manufacture = $this->settings->is_manufacture_switch_on();


    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\RawToFinishGoods\Model\RawToFinishGoodsView($this->table_name));
        $sql = "
        where $this->table_name.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever($this->table_name,$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function get_conversion(){
        return $this->assistant->crud->object_vars_by_model(new \App\RawToFinishGoods\Model\RawToFinishGoodsView($this->table_name),$this);
    }

    public function get_activities($document_id){
        $affected_ids = array($document_id);
        return (new Activity($this->assistant->crud->connection))->get_list(array('affected_ids'=>$affected_ids))->data;

    }


    public function get_document($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\RawToFinishGoods\Model\RawToFinishGoodsDocumentView($this->table_name));
        $sql = " left join documents on documents.document_id = $this->table_name.document_id 
        left join branches on branches.branch_id = documents.branch_id 
        left join checked_documents on checked_documents.document_id = $this->table_name.document_id 
        left join item_batches on item_batches.id = $this->table_name.batch 
        where $this->table_name.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        //নিচের মডেলটাকে Document view ধরে query result থেকে যা আসবে তা এই মডেল্ এর সাথে merge করে দিতে হবে।
        $new_goods_document = new \App\RawToFinishGoods\Model\RawToFinishGoodsDocumentView($this->table_name);

        foreach ($this->assistant->crud->retriever($this->table_name,$columns,$sql,$data) as $key => $value){
            $new_goods_document->$key = $value;
        }
        $new_goods_document->grand_total = $this->assistant->number->amount($new_goods_document->grand_total);

        $new_goods_document->material_grand_total = $this->assistant->number->amount($new_goods_document->material_grand_total);
        $new_goods_document_custom_property_view = new \App\RawToFinishGoods\Model\RawToFinishGoodsDocumentCustomPropertyView();
        $array_instance = new ArrayAction();
        $string_instance = new StringAction();
        $manufacture_instance = new ManufactureType();
        $new_goods_item_instance = new RawToFinishGoodsItem($this->assistant->crud->connection,$this->new_item_table_name);
        $material_item_instance = new RawToFinishGoodsMaterialItem($this->assistant->crud->connection,$this->material_item_table_name);
        $support_image_instance = new SupportImage($this->assistant->crud->connection);
        $filter = $array_instance->query_in_array($manufacture_instance->options,array(
            "id" => $this->document_type_option_id ///
        ));

        if ($filter){
            $new_goods_document_custom_property_view->document_type_option_name = $filter['name'];
        }
        if ($new_goods_document->document_id){
            $new_goods_document_custom_property_view->material_all_total = $new_goods_document->material_grand_total + $new_goods_document->labor_cost + $new_goods_document->transport_cost + $new_goods_document->other_cost;
            $new_goods_document_custom_property_view->different_date = 0;
            $new_goods_document_custom_property_view->document_time = $this->assistant->time->text_date_time(TIME_FORMAT,$new_goods_document->time);
            $new_goods_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$new_goods_document->issue_date);
            if ($this->assistant->time->text_date_time("Y-m-d",$new_goods_document->time) != $this->assistant->time->text_date_time("Y-m-d",$new_goods_document->issue_date)){
                $new_goods_document_custom_property_view->different_date = 1;
                $new_goods_document_custom_property_view->date_format_issue_date = $this->assistant->time->text_date_time("Y-m-d",$new_goods_document->time);

            }
            $new_goods_document_custom_property_view->print_date = $this->assistant->time->current_time_stamp();
            $new_goods_document_custom_property_view->issue_date = $this->assistant->time->text_date_time(TIME_FORMAT,$new_goods_document->issue_date);

            if ($new_goods_document->check_status_text){
                $new_goods_document->check_status_text = $string_instance->readable_text($new_goods_document->check_status_text);
            }

            $new_goods_document_custom_property_view->new_items = $new_goods_item_instance->get_manufacture_items($document_id);
            $new_goods_document_custom_property_view->material_items = $material_item_instance->get_manufacture_items($document_id);
            foreach ($new_goods_document_custom_property_view->material_items as $item){
                $new_goods_document_custom_property_view->purchase_price_total += $item['line_purchase_price'];
            }

            $change_total = $new_goods_document->material_grand_total - $new_goods_document_custom_property_view->purchase_price_total;
            $change_text = "";
            if ($change_total < 0){
                $change_text = "over";
            }
            else{
                $change_text = "under";
            }


            $new_goods_document_custom_property_view->change_text = $change_text;
            $new_goods_document_custom_property_view->change_total = abs($change_total);
            $new_goods_document_custom_property_view->change_percent = $this->assistant->number->amount(abs($change_total) / $new_goods_document->material_grand_total * 100);

            $new_goods_document_custom_property_view->support_images = $support_image_instance->get_images($document_id);
            if ($new_goods_document_custom_property_view->support_images){
                $new_goods_document_custom_property_view->support_image_available = 1;
            }
            $new_goods_document_custom_property_view->activities = $this->get_activities($document_id);

        }


        $document_action_permissions = (new PageComponent($this->assistant->crud->connection))->document_action_permissions($this->document_type_id,$this->document_type_option_id);


        $document_action_instance = new \App\Document\Model\DocumentActionSwitch();
        foreach ($document_action_permissions as $action => $value){
            $document_action_instance->$action = $value;
        }

        $maintainer_info = (new Document($this->assistant->crud->connection))->document_maintainer_info($new_goods_document->receiver_id,$new_goods_document->creator_id,$new_goods_document->check_user_id,"",$new_goods_document->branch_id);
        return array_merge($this->assistant->crud->object_vars_by_model(new \App\RawToFinishGoods\Model\RawToFinishGoodsDocumentView(),
            $new_goods_document),
            get_object_vars($new_goods_document_custom_property_view),
            $maintainer_info,
            $document_action_instance->get_action_data(),
            $document_action_permissions);
    }

    public function get_list($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $document_id = $requirement['document_id'] ?? '';
        $search_keyword = $requirement['search_keyword'] ?? '';

        $multiple_result = true;
        if ($document_id){
            $multiple_result = false;
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\RawToFinishGoods\Model\RawToFinishGoodsBasicView($this->table_name));

        $sql = "left join documents on documents.document_id = $this->table_name.document_id 
        left join profiles as creator_profile on creator_profile.user_id = documents.creator_id  
        where documents.active != :delete  ";

        $data = array(
            ":delete" => 2,
        );
        if ($document_id){
            $sql .= " and $this->table_name.document_id = :document_id ";
            $data[':document_id'] = $document_id;
        }
        if (!$document_id){
            $sql .= '  and documents.branch_id = :branch_id ';
            $data[':branch_id'] = $this->assistant->client->logged_branch_id();
        }

        if ($search_keyword){
            $sql .= " and 
            ( 
            $this->table_name.memo_number like :memo_keyword or 
            documents.member_id like :member_keyword or 
            documents.time like :time_keyword 
            )
            ";
            $data = array_merge($data,array(
                ":member_keyword" => "%$search_keyword%",
                ":memo_keyword" => "%$search_keyword%",
                ":time_keyword" => "%$search_keyword%",
            ));
        }


        if ($limit and !$document_id){
            $sql .= " order by $this->table_name.id desc limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever($this->table_name,$columns,$sql,$data,$multiple_result);

        if ($multiple_result){
            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['doc_time'] = $this->assistant->time->text_date_time("d M",$item['time']);
                $debugger->data[$index]['document_check_switch'] = 1;
            }
        }
        elseif($debugger->data){
            $debugger->data['doc_time'] = $this->assistant->time->text_date_time("d M",$debugger->data['time']);
            $debugger->data['document_check_switch'] = 1;
        }

        $debugger->status = 1;
        return $debugger;

    }

    public function get_basic($document_id){
        return $this->get_list(array("document_id" => $document_id),1)->data;
    }

    public function create(){
        //save manufacture finish_goods
        $this->assistant->crud->creator($this->table_name,$this->assistant->crud->prepare_insert_data($this->model,$this));

    }

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'issue_date' => 'required|date',

            //// finish_goods items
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

            "labor_cost" => "numeric|positive_number",
            "transport_cost" => "numeric|positive_number",
            "other_cost" => "numeric|positive_number",
            "set_number" => "numeric|positive_number|min:1",

        ];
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
        $setting_instance = $this->settings;
        $unit_instance = new Unit($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);

        $this->branch_item_ids = $_REQUEST['branch_item_id'] ?? array();

        $item_quantities = $_REQUEST['quantity'] ?? array();
        $item_units = $_REQUEST['item_unit'] ?? array();
        $item_rates = $_REQUEST['rate'] ?? array();
        $item_sizes = $_REQUEST['item_size'] ?? array();
        $item_inventory_types = $_REQUEST['item_inventory_type'] ?? array();
        $item_stock_type = $_REQUEST['stock_type'] ?? array();

        $stock_type_instance = new ItemStockType();

        $this->branch_items = $branch_item_instance->get_stocks($this->branch_item_ids,true);


        $branch_item_sizes = array();
        if ($setting_instance->item_additional_fields['size']['active']){
            $branch_item_sizes = (new BranchItemSize($this->assistant->crud->connection))->get_multiple_branch_item_sizes($this->branch_item_ids);
        }

        $branch_item_inventory_types = array();
        if ($this->manufacture){
            $branch_item_inventory_types = (new BranchItemInventoryType($this->assistant->crud->connection))->get_multiple_branch_item_inventory_types($this->branch_item_ids);
        }

        $combined_stocks = array();
        if ($this->manufacture and $this->settings->item_additional_fields['size']['active']) {
            $combined_stocks = (new CombinedAdditionalStock($this->assistant->crud->connection))->get_multiple_combined_additional_stocks($this->branch_item_ids);
        }

        $stock_wise_data = array(
            "sizes" => $branch_item_sizes,
            "inventory_types" => $branch_item_inventory_types,
            "combined_stocks" => $combined_stocks,
        );

        foreach ($this->branch_item_ids as $index => $branch_item_id){

            $stock_item = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if (!$stock_item){
                throw new Exception("Branch item not found");
            }

            $item_id = $id_information_instance->number_to_id($id_information_instance->id_info($branch_item_id,"option"));


            $item = array(
                "branch_item_id" => $branch_item_id,
                "quantity" => $item_quantities[$index] * $this->set_number,
                "flat_quantity" => 0,
                "flat_rate" => 0,
                "rate" => $item_rates[$index],
                "stock_type" => $item_stock_type[$index],
                "unit_id" => $item_units[$index],
                "branch_item_size_id" => $item_sizes[$index] ?? '',
                "branch_item_inventory_type_id" => $item_inventory_types[$index] ?? '',
                "default_unit_id" => $stock_item['default_unit_id'],
                "name" => $stock_item['name'],
                "size" => '',
                "batch" => 0,
                "expire_date" => '',
                "inventory_type" => '',
                "combined_stock_id" => '',
                "promotion_status" => $stock_item['promotion_status'],
                "promotion_category" => $stock_item['promotion_category'],
                "item_id" => $item_id
            ); /// line total,grand total,offer total etc added in calculation function


            if ($item['stock_type'] == "raw_material" and ( $this->document_type_option_id == 14 or $this->document_type_option_id == 40 ) ){
                $this->material_items[] = $item;
            }
            else if ($item['stock_type'] == "pipeline" and $this->document_type_option_id == 41){
                $this->material_items[] = $item;
            }
            else if ($item['stock_type'] == "refurbished" and $this->document_type_option_id == 43){
                $this->material_items[] = $item;
            }
            else if ($item['stock_type'] == "raw_material" and $this->document_type_option_id == 43){
                $this->material_items[] = $item;
            }


            else{
                $this->new_items[] = $item;
            }

            $this->item_ids[] = $item_id;
        }
        $this->item_units = $unit_instance->get_multiple_item_units($this->item_ids);

        foreach ($this->material_items as $index => $item){
            $branch_item_id = $item['branch_item_id'];
            //filter branch item
            $stock_item = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if (!$stock_item){
                throw new Exception("Branch item not found");
            }



            $quantity = $item['quantity'];
            $unit_id = $item['unit_id'];
            $rate = $item['rate'];
            $item_id = $item['item_id'];

            $flat_quantity = $unit_instance->item_unit_quantity($quantity,$unit_id,"default",
                $array_instance->query_in_array($this->item_units,array(
                    "item_id" => $item_id
                ),true),
                $stock_item['default_unit_id']
            );

            $flat_rate = $unit_instance->item_unit_price($rate,$unit_id,"default",
                $array_instance->query_in_array($this->item_units,array(
                    "item_id" => $item_id
                ),true),
                $stock_item['default_unit_id']
            );

            $this->material_items[$index]['flat_quantity'] = $flat_quantity;
            $this->material_items[$index]['flat_rate'] = $flat_rate;
            $item = $this->material_items[$index];


            $stock_ids = array(
                "branch_item_size_id" => $item['branch_item_size_id'] ?? '',
                "branch_item_id" => $branch_item_id,
                "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
            );


            $stock_validation = $stock_type_instance->validation($this->settings,$stock_wise_data,$stock_item,$stock_ids,$item['flat_quantity']);
            foreach ($stock_validation as $key => $value){
                $this->material_items[$index][$key] = $value;
            }

        }
        foreach ($this->new_items as $index => $item){
            $branch_item_id = $item['branch_item_id'];
            //filter branch item
            $stock_item = $array_instance->query_in_array($this->branch_items,array(
                "branch_item_id" => $branch_item_id
            ));
            if (!$stock_item){
                throw new Exception("Branch item not found");
            }



            $quantity = $item['quantity'];
            $unit_id = $item['unit_id'];
            $rate = $item['rate'];
            $item_id = $item['item_id'];

            $flat_quantity = $unit_instance->item_unit_quantity($quantity,$unit_id,"default",
                $array_instance->query_in_array($this->item_units,array(
                    "item_id" => $item_id
                ),true),
                $stock_item['default_unit_id']
            );

            $flat_rate = $unit_instance->item_unit_price($rate,$unit_id,"default",
                $array_instance->query_in_array($this->item_units,array(
                    "item_id" => $item_id
                ),true),
                $stock_item['default_unit_id']
            );

            $this->new_items[$index]['flat_quantity'] = $flat_quantity;
            $this->new_items[$index]['flat_rate'] = $flat_rate;
            $this->new_items[$index]["expire_date"] =
                (($stock_item['expire_day'] or $_REQUEST['expire_date'][$index]) and $this->settings->item_additional_fields['batch']['active'])
                    ? ($_REQUEST['expire_date'][$index] ? $_REQUEST['expire_date'][$index] :  $this->assistant->time->next_time($stock_item['expire_day'],0,0,"Y-m-d",$this->assistant->time->current_time_stamp()))
                    : "0000-00-00";


            $item = $this->new_items[$index];

            $stock_ids = array(
                "branch_item_size_id" => $item['branch_item_size_id'] ?? '',
                "branch_item_id" => $branch_item_id,
                "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
            );


            $stock_validation = $stock_type_instance->validation($this->settings,$stock_wise_data,$stock_item,$stock_ids,$item['flat_quantity'],false);
            foreach ($stock_validation as $key => $value){
                $this->new_items[$index][$key] = $value;
            }

        }


        if ($setting_instance->item_additional_fields['batch']['active']) {
            $stock_adjustments = (new DocumentBaseStock($this->assistant->crud->connection))->expected_adjustment_records($this->material_items,$this->assistant->client->logged_branch_id());

            $batch_wise_items = array();

            foreach ($this->material_items as $delivery_item){
                $additional_stock_id = '';
                if ($setting_instance->item_additional_fields['size']['active'] and $setting_instance->is_manufacture_switch_on()){
                    $additional_stock_id = $delivery_item['combined_stock_id'];
                }
                elseif ($setting_instance->item_additional_fields['size']['active']){
                    $additional_stock_id = $delivery_item['branch_item_size_id'];

                }
                elseif ($setting_instance->is_manufacture_switch_on()){
                    $additional_stock_id = $delivery_item['branch_item_inventory_type_id'];

                }

                $stock_adjustment = $array_instance->query_in_array($stock_adjustments,array(
                    "branch_item_id" => $delivery_item['branch_item_id'],
                    "additional_stock_id" => $additional_stock_id,
                ));


                foreach ($stock_adjustment['adjustment_items'] as $item){
                    $batch_wise_items[] = array_merge($delivery_item,array(
                        "quantity" =>$unit_instance->item_unit_quantity($item['amount'],$delivery_item['default_unit_id'],$delivery_item['unit_id'],$array_instance->filter_in_array($this->item_units,array(
                            "item_id" => $delivery_item['item_id'],
                        )),$delivery_item['default_unit_id']),
                        "flat_quantity" => $item['amount'],
                        "batch" => $item['batch'],
                        "expire_date" => $item['expire_date'],
                    ));
                }
            }

            $this->material_items = $batch_wise_items;
        }


    }

    public function calculation(){
        $calculated_data = array(
            "grand_total" => 0,
            "material_grand_total" => 0,
        );

        foreach ($this->material_items as $index => $item){
            $line_calculation = $this->line_calculation($item);
            $calculated_data['material_grand_total'] += $line_calculation['grand_total'];
            ///update item fields
            $this->material_items[$index]['line_total'] = $line_calculation['line_total'];
            $this->material_items[$index]['grand_total'] = $line_calculation['grand_total'];
        }

        foreach ($this->new_items as $index => $item){
            $line_calculation = $this->line_calculation($item);
            $calculated_data['grand_total'] += $line_calculation['grand_total'];

            ///update item fields
            $this->new_items[$index]['line_total'] = $line_calculation['line_total'];
            $this->new_items[$index]['grand_total'] = $line_calculation['grand_total'];
        }

        $this->grand_total = $calculated_data['grand_total'];
        $this->material_grand_total = $calculated_data['material_grand_total'];

        return $calculated_data;
    }

    public function line_calculation($item){
        $number_action = new NumberAction();
        $line_total_data = array(
            "line_total" => 0,
            "rate" => 0,
            "quantity" => 0,
            "grand_total" => 0,
            "name" => 0,
        );
        $line_total_data['rate'] = $item['rate'];
        $line_total_data['quantity'] = $item['quantity'];

        $line_total_data['line_total'] = $number_action->amount($line_total_data['rate'] * $line_total_data['quantity']);
        $line_total_data['grand_total'] = $line_total_data['line_total'];


        return $line_total_data;
    }

    public function form_data_collection(){
        $this->duplication_remove_of_request_items();
        $this->issue_date = $_REQUEST['issue_date'] ?? $this->issue_date;
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->memo_number = $_REQUEST['memo_number'] ?? $this->memo_number;
        $this->template_id = $_REQUEST['template'] ?? $this->template_id;
        $this->labor_cost = $_REQUEST['labor_cost'] ?? $this->labor_cost;
        $this->transport_cost = $_REQUEST['transport_cost'] ?? $this->transport_cost;
        $this->other_cost = $_REQUEST['other_cost'] ?? $this->other_cost;
        $this->set_number = $_REQUEST['set_number'] ?? $this->set_number;

        $this->labor_cost *= $this->set_number;
        $this->transport_cost *= $this->set_number;
        $this->other_cost *= $this->set_number;

        return true;
    }

    public function batch_name_generator(){
        $last_update_instance = new LastUpdate($this->assistant->crud->connection);
        $template_instance = new ManufactureTemplate($this->assistant->crud->connection);
        $template_instance->update_properties($this->template_id);

        $last_update_instance->update_properties("manufacture_template","batch_id","","");

        $next_amount = intval($last_update_instance->value) + 1;
        $last_update_instance->value = $next_amount;

        $this->batch = $template_instance->template_id ." - ".$next_amount;

        $last_update_instance->assign();

    }

    public function generate_financial_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);
        $new_goods_document_element_id = 52;
        $material_document_element_id = 50;

        $labor_cost_document_element_id = 138;
        $transport_cost_document_element_id = 139;
        $other_cost_document_element_id = 140;

        if ($this->document_type_option_id == 40){
            $new_goods_document_element_id = 107;
            $material_document_element_id = 106;

            $labor_cost_document_element_id = 144;
            $transport_cost_document_element_id = 145;
            $other_cost_document_element_id = 146;
        }
        elseif ($this->document_type_option_id == 41){
            $new_goods_document_element_id = 113;
            $material_document_element_id = 112;

            $labor_cost_document_element_id = 141;
            $transport_cost_document_element_id = 142;
            $other_cost_document_element_id = 123;
        }
        elseif ($this->document_type_option_id == 43){
            $new_goods_document_element_id = 118;
            $material_document_element_id = 117;

            $labor_cost_document_element_id = 147;
            $transport_cost_document_element_id = 148;
            $other_cost_document_element_id = 149;
        }



        foreach ($this->new_items as $item){
            $advance_sources = array();
            // item account entry
            $description = $item['name'];
            if ($this->settings->item_additional_fields['size']['active'] and $this->manufacture){
                $advance_sources[] = $item['combined_stock_id'];
//                $description .= ' - '.$item['size'];
//                $description .= " - ".$item['inventory_type'];
            }
            elseif ($this->settings->item_additional_fields['size']['active']){
                $advance_sources[] = $item['branch_item_size_id'];
//                $description .= ' - '.$item['size'];
            }

            elseif ($this->manufacture){
                $advance_sources[] = $item['branch_item_inventory_type_id'];
//                $description .= " - ".$item['inventory_type'];
            }
            $accounts_manager_instance->add_registry($new_goods_document_element_id,$this->receiver_id,$item['branch_item_id'],$item['line_total'],"Finish goods item ".$description,join(',',$advance_sources),"",$item['flat_quantity']);

        }

        //labor cost
        $accounts_manager_instance->add_registry($labor_cost_document_element_id,$this->receiver_id,"",$this->labor_cost,"Labor cost");
        //transport cost
        $accounts_manager_instance->add_registry($transport_cost_document_element_id,$this->receiver_id,"",$this->transport_cost,"Transport cost");
        //other cost
        $accounts_manager_instance->add_registry($other_cost_document_element_id,$this->receiver_id,"",$this->other_cost,"Other cost");


        return $accounts_manager_instance->execute();
    }


    public function generate_stock_accounts(){
        $setting_instance = $this->settings;
        $accounts_manager_instance = new AccountsManager($this->assistant->crud->connection,$this->document_id,$setting_instance->stock_business_type_id,$this->assistant->client->logged_branch_id(),$this->document_type_option_id);


        $new_goods_document_element_id = 53;
        $material_document_element_id = 51;

        if ($this->document_type_option_id == 40){
            $new_goods_document_element_id = 109;
            $material_document_element_id = 108;
        }

        elseif ($this->document_type_option_id == 41){
            $new_goods_document_element_id = 115;
            $material_document_element_id = 114;
        }
        elseif ($this->document_type_option_id == 43){
            $new_goods_document_element_id = 120;
            $material_document_element_id = 119;
        }



        foreach ($this->material_items as $item){
            $advance_sources = array();
            // item stock account entry
            $description = $item['name'];
            if ($this->settings->item_additional_fields['size']['active'] and $this->manufacture){
                $advance_sources[] = $item['combined_stock_id'];
//                $description .= ' - '.$item['size'];
//                $description .= " - ".$item['inventory_type'];
            }
            elseif ($this->settings->item_additional_fields['size']['active']){
                $advance_sources[] = $item['branch_item_size_id'];
//                $description .= ' - '.$item['size'];
            }

            elseif ($this->manufacture){
                $advance_sources[] = $item['branch_item_inventory_type_id'];
//                $description .= " - ".$item['inventory_type'];
            }

            $accounts_manager_instance->add_registry($material_document_element_id,'',$item['branch_item_id'],$item['flat_quantity'],"Raw material item ".$description,join(',',$advance_sources),'',$item['flat_rate'],0,"",$item['expire_date'],$item['batch']);
        }

        foreach ($this->new_items as $item){
            $advance_sources = array();
            // item stock account entry
            $description = $item['name'];
            if ($this->settings->item_additional_fields['size']['active'] and $this->manufacture){
                $advance_sources[] = $item['combined_stock_id'];
//                $description .= ' - '.$item['size'];
//                $description .= " - ".$item['inventory_type'];
            }
            elseif ($this->settings->item_additional_fields['size']['active']){
                $advance_sources[] = $item['branch_item_size_id'];
//                $description .= ' - '.$item['size'];
            }

            elseif ($this->manufacture){
                $advance_sources[] = $item['branch_item_inventory_type_id'];
//                $description .= " - ".$item['inventory_type'];
            }

            $accounts_manager_instance->add_registry($new_goods_document_element_id,'',$item['branch_item_id'],$item['flat_quantity'],"Finish Goods item ".$description,join(',',$advance_sources),'',$item['flat_rate'],0,"",$item['expire_date'],$this->batch);
        }


        return $accounts_manager_instance->execute();
    }

    public function save_items(){

        $new_goods_item_instance = new RawToFinishGoodsItem($this->assistant->crud->connection,$this->new_item_table_name);
        $new_goods_item_instance->document_id = $this->document_id;
        foreach ($this->new_items as $item){
            $new_goods_item_instance->branch_item_id = $item['branch_item_id'];
            $new_goods_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $new_goods_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $new_goods_item_instance->combined_stock_id = $item['combined_stock_id'];
            $new_goods_item_instance->quantity = $item['quantity'];
            $new_goods_item_instance->flat_quantity = $item['flat_quantity'];
            $new_goods_item_instance->rate = $item['rate'];
            $new_goods_item_instance->line_total = $item['line_total'];
            $new_goods_item_instance->unit_id = $item['unit_id'];
            $new_goods_item_instance->expire_date = $item['expire_date'];
            $new_goods_item_instance->batch = $item['batch'];

            $new_goods_item_instance->create();
        }


        $material_item_instance = new RawToFinishGoodsMaterialItem($this->assistant->crud->connection,$this->material_item_table_name);
        $material_item_instance->document_id = $this->document_id;
        foreach ($this->material_items as $item){
            $material_item_instance->branch_item_id = $item['branch_item_id'];
            $material_item_instance->branch_item_size_id = $item['branch_item_size_id'];
            $material_item_instance->branch_item_inventory_type_id = $item['branch_item_inventory_type_id'];
            $material_item_instance->combined_stock_id = $item['combined_stock_id'];
            $material_item_instance->quantity = $item['quantity'];
            $material_item_instance->flat_quantity = $item['flat_quantity'];
            $material_item_instance->rate = $item['rate'];
            $material_item_instance->line_total = $item['line_total'];
            $material_item_instance->unit_id = $item['unit_id'];
            $material_item_instance->expire_date = $item['expire_date'];
            $material_item_instance->batch = $item['batch'];

            $material_item_instance->create();
        }
        
        return true;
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
            $this->form_item_data_collection();

            $this->calculation();

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;

                $document_instance = new Document($this->assistant->crud->connection);
                $document_info = $document_instance->create_document($this->document_type_id,$this->document_type_option_id,$this->assistant->client->logged_branch_id(),$this->receiver_id);
                $this->document_id = $document_info->document_id;

                /// generate batch number
                if ($this->settings->item_additional_fields['batch']['active']){
//                    $this->batch_name_generator();
                    $this->batch = (new ItemBatch($this->assistant->crud->connection))->get_next_batch($this->document_type_id,$this->document_type_option_id);

                }

                /// save manufacture finish_goods information
                $this->create();
                (new DocumentNote($this->assistant->crud->connection))->save_note($this->document_id,$this->issue_date,$this->note);

                //save finish_goods items information
                $this->save_items();
                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                /// save financial accounts entries
                $generate_accounts = $this->generate_financial_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
                }

                /// save stock accounts entries
                $generate_accounts = $this->generate_stock_accounts();
                if (!$generate_accounts->status){
                    $debugger_instance->merge_issues_from_other($generate_accounts);
                }

                $this->save_activity($this->document_id,"add");

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->add_property('stock_updates',(new BranchItem($this->assistant->crud->connection))->get_stocks($this->branch_item_ids));

                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        if ($debugger_instance->status){

            $debugger_instance->data = $this->get_basic($this->document_id);
        }

        return $debugger_instance;
    }




    public function edit_form_data_validation(){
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

    public function edit_form_data_collection(){
        $this->note = $_REQUEST['note'] ?? $this->note;
        $this->memo_number = $_REQUEST['memo_number'] ?? $this->memo_number;
        $this->document_id = $_REQUEST['document_id'] ?? $this->document_id;
        return true;
    }


    public function edit_basic(){
        return $this->assistant->crud->modifier($this->table_name,"where document_id = :document_id",array(
            "updates" => array(
                "note" => $this->note,
                "memo_number" => $this->memo_number
            ),
            "condition_data" => array(
                ":document_id" => $this->document_id
            )
        ));
    }


    public function edit(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->edit_form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->edit_form_data_collection();


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){

                $this->assistant->crud->connection = $transaction->connection;


                /// update invoice sale information
                $this->edit_basic();
                (new DocumentNote($this->assistant->crud->connection))->save_note($this->document_id,$this->issue_date,$this->note);

                // save document profs
                $image_upload = $this->save_images();
                if (!$image_upload->status){
                    $debugger_instance->merge_issues_from_other($image_upload);
                }

                $this->save_activity($this->document_id,"edit");

                $debugger_instance->add_property("document_id",$this->document_id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                    $debugger_instance->add_message("Updated");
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
            new MysqlTransaction(function ($transaction) use($document_id,&$debugger){
                $this->assistant->crud->connection = $transaction->connection;

                $this->update_properties($document_id);

                $document_instance = new Document($this->assistant->crud->connection);
                $document_instance->update_properties($document_id);
                $delete_accounts_adjustment = (new AccountsDeleteAdjustment($this->assistant->crud->connection,$document_id,$document_instance->branch_id,$document_instance->type_option))->execute();

                if (!$delete_accounts_adjustment->status){
                    $debugger->merge_issues_from_other($delete_accounts_adjustment);
                }
                else{
                    $document_instance->delete($document_id);
                    $this->save_activity($document_id,"delete");
                }
                $debugger->add_property('document_id',$document_id);
                $debugger->add_property('description',$document_instance->member_id);


                if (!$debugger->issue_found()){
                    $transaction->status = 1;
                    $debugger->status = 1;
                    $debugger->add_message("Delete successful");
                }

            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
                $debugger->status = 0;
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }

    public function status_update($document_id,$status){
        return $this->assistant->crud->modifier($this->table_name,"where document_id = :document_id",array(
            "updates" => array(
                "active" => $status,
            ),
            "condition_data" => array(
                ":document_id" => $document_id
            )
        ));
    }

}