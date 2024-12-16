<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/16/2021
 * Time: 11:10 AM
 */

class Item
{
    public $model;
    public $assistant;

    use \App\Item\Model\ItemTrait;
    use SupportImageActionTrait;

    public $category = "";
    public $brand = "";
    public $group_name = "";
    public $unit_name = "";
    public $default_unit_name = "";
    public $assignable_branches = array();
    public $assigned_branches = array();
    public $item_units = array();
    public $promotion_rules = array();
    public $promotion_start_date = "";
    public $promotion_start_hour = "";
    public $promotion_end_date = "";
    public $promotion_end_hour = "";
    public $barcode_blob = "";
    public $qrcode_blob = "";
    public $rack_id = "";
    public $rack = "";
    public $rack_ids = array();
    public $size = "";
    public $size_ids = array();
    public $sizes = array();
    public $images = array();
    public $rating_info = array();

    public $stock_alerts = array();

    public $inventory_type = "";
    public $inventory_type_ids = array();
    public $inventory_types = array();
    

    public $item_additional_fields = array();
    public $manufacture = 0;
    public $settings;

    public function __construct($connection = null)
    {
        $this->model = new App\Item\Model\Item();
        $this->assistant = new CommonAssistant($connection);
        $this->settings = new Setting($this->assistant->crud->connection);
        $this->settings->update_property();
        $this->settings->update_item_additional_fields_property();
        $this->settings->update_required_document_property();
        $this->item_additional_fields = $this->settings->item_additional_fields;
        $this->manufacture = $this->settings->is_manufacture_switch_on();


    }

    public function update_properties($item_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemView());
        $sql = "
        left join tags as brand_tag on brand_tag.id = items.brand_id   
        left join tags as group_tag on group_tag.id = items.group_id   
        left join tags as category_tag on category_tag.id = items.category_id   
        
        left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id    
        where items.item_id = :item_id";
        $data = array(
            ":item_id" => $item_id,
        );

//        echo $columns;
        $result = $this->assistant->crud->retriever("items",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        $item_unit_instance = new Unit($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $this->item_units = $item_unit_instance->get_units($this->item_id);
        $this->assigned_branches = $branch_item_instance->get_assigned($this->item_id);
        if ($this->promotion_start_time == "0000-00-00 00:00:00"){
            $this->promotion_start_time = $this->assistant->time->current_time_stamp();
        }
        if ($this->promotion_end_time == "0000-00-00 00:00:00"){
            $this->promotion_end_time = $this->assistant->time->current_time_stamp();
        }

        $this->promotion_rules_property_update();

        if ($this->item_additional_fields['rack']['active']){
            $racks = (new Rack($this->assistant->crud->connection))->get_racks($this->item_id);
            $rack_names = array();
            foreach ($racks as $rack){
                $this->rack_ids[] = $rack['rack_id'];
                $rack_names[] = $rack['rack_name'];
            }
            if (!$rack_names){
                $rack_names[] = "Uncategorized";

            }
            $this->rack = join(",",$rack_names);
        }


        if ($this->item_additional_fields['size']['active']) {

            $item_sizes = (new ItemSize($this->assistant->crud->connection))->get_item_sizes($this->item_id);
            $size_names = array();
            foreach ($item_sizes as $size) {
                $this->size_ids[] = $size['size_id'];
                $size_names[] = $size['size'];
            }
            $this->size = join(",", $size_names);
            $this->sizes = $item_sizes;
        }
        if ($this->item_additional_fields['stock_alert']['active']) {
            $this->stock_alerts = (new StockAlert($this->assistant->crud->connection))->get_stock_alerts($item_id);
        }

        if ($this->manufacture) {

            $item_inventory_types = (new ItemInventoryType($this->assistant->crud->connection))->get_item_inventory_types($this->item_id);
            $inventory_type_names = array();
            foreach ($item_inventory_types as $inventory_type) {
                $this->inventory_type_ids[] = $inventory_type['inventory_type_id'];
                $inventory_type_names[] = $inventory_type['inventory_type'];
            }
            $this->inventory_type = join(",", $inventory_type_names);
            $this->inventory_types = $item_inventory_types;
        }

        $this->images = (new SupportImage($this->assistant->crud->connection))->get_images($this->item_id);

        $this->warranty_switch = intval($this->warranty_switch);




        return true;

    }

    public function get_ecommerce_item($item_id){
        $item_info = $this->assistant->crud->retriever("items","item_id",
            "
            where items.code = :item_id or items.model_number = :item_id or items.item_id = :item_id  or items.url_name = :item_id 
            "
            ,array(
            ":item_id" => $item_id
        ));
        $this->item_id = $item_info['item_id'] ?? '';
        if ($this->item_id){
            $this->update_properties($this->item_id);
        }

        $this->rating_info = (new ItemReview($this->assistant->crud->connection))->item_rating_data($this->item_id);

        $this->selling_price = $this->assistant->number->amount($this->selling_price,2);
        $this->purchase_price = $this->assistant->number->amount($this->purchase_price,2);
        $this->vat_amount = $this->assistant->number->amount($this->vat_amount,2);
        if ($this->barcode){
            $this->barcode_blob = (new EncryptAction())->barcode_generator($this->barcode);

        }

        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $default_branch = (new Branch($this->assistant->crud->connection))->default_branch((new Branch($this->assistant->crud->connection))->ecommerce_branch_name);

        $branch_items = $branch_item_instance->estimate_branch_items(array(
            "branch_item_ids" => $branch_item_instance->get_branch_item_id($this->item_id,$default_branch['branch_id'] ?? ''),
            "shopping" => true
        ),1)->data;


        $item_info = $this->assistant->crud->object_vars_by_model(new App\Item\Model\ItemEcommercePropertyView(),$this);

        return array_merge($item_info,$branch_items[0] ?? array());
    }

    public function update_config_properties($item_id){
        $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemConfigView());
        $sql = "
        where items.item_id = :item_id";
        $data = array(
            ":item_id" => $item_id,
        );

        $result = $this->assistant->crud->retriever("items",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function update_seo_properties($url_name){
        $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemSEOView());
        $sql = "
        where items.url_name = :url_name";
        $data = array(
            ":url_name" => $url_name,
        );

        $result = $this->assistant->crud->retriever("items",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }


    public function get_item_by_barcode($code){
        $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemSimpleView());
        $sql = "
        where items.code = :code or items.barcode = :barcode or items.qrcode = :qrcode";
        $data = array(
            ":code" => $code,
            ":barcode" => $code,
            ":qrcode" => $code,
        );

        return $this->assistant->crud->retriever("items",$columns,$sql,$data);

    }


    public function default_unit_id($item_id){

        $result = $this->assistant->crud->retriever("items","default_unit_id","where item_id = :item_id",array(
            ":item_id" => $item_id
        ));
        return $result ? $result['default_unit_id'] : 0;
    }
    public function item_bonus_calculation($item,$promotion_rules){
        $result = array(
            'bonus_id' => 0,
            'bonus_quantity' => 0,
            'bonus_amount' => 0,
        );
        $array_instance = new ArrayAction();
        $number_instance = $this->assistant->number;
        /// bonus calculation
        ///
        $item['promotion_status'] = 0;
        $current_time = $this->assistant->time->current_time_stamp();
        if ($item['promotion_start_time'] <= $current_time and $item['promotion_end_time'] >= $current_time ){
            $item['promotion_status'] = 1;
        }

        if ($item['promotion_status']){
            $rule_of_bonus = array();

            $item_bonus_rules = $array_instance->query_in_array($promotion_rules,array(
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

    public function promotion_rules_property_update(){
        $promotion_rule_instance = new PromotionRule($this->assistant->crud->connection);

        $this->promotion_start_date = $this->assistant->time->text_date_time("Y-m-d",$this->promotion_start_time);
        $this->promotion_start_hour = $this->assistant->time->text_date_time("H:i",$this->promotion_start_time);

        $this->promotion_end_date = $this->assistant->time->text_date_time("Y-m-d",$this->promotion_end_time);
        $this->promotion_end_hour = $this->assistant->time->text_date_time("H:i",$this->promotion_end_time);

        /// promotion rules
        $this->promotion_rules = $promotion_rule_instance->get_promotion_rules($this->item_id);

        $current_time = $this->assistant->time->current_time_stamp();

        if ($this->promotion_start_time <= $current_time and $this->promotion_end_time >= $current_time && $this->promotion_status){
            $this->promotion_status = 1;
        }
        else{
            $this->promotion_status = 0;
        }

    }

    public function get_item(){
        $this->selling_price = $this->assistant->number->amount($this->selling_price,2);
        $this->purchase_price = $this->assistant->number->amount($this->purchase_price,2);
        $this->vat_amount = $this->assistant->number->amount($this->vat_amount,2);
//        $this->barcode_blob = $this->barcode ? (new EncryptAction())->barcode_generator($this->barcode) : '';
//        $this->qrcode_blob = $this->qrcode ? (new EncryptAction())->qrcode_generator($this->qrcode) : '';
        return $this->assistant->crud->object_vars_by_model(new App\Item\Model\ItemPropertyView(),$this);

    }
    public function barcode_report_data($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();


        $search_keyword = $requirement['search_keyword'] ?? '';
        $search_keyword = trim($search_keyword);
        $item_ids = $requirement['item_ids'] ?? '';
        $category = $requirement['category'] ?? '';
        $group = $requirement['group'] ?? '';
        $brand = $requirement['brand'] ?? '';
        $active_status = $requirement['active_status'] ?? 1;
        $barcode_zip = $requirement['barcode_zip'] ?? 0;
        $item_set_mode = $requirement['item_set_mode'] ?? 0;
        $item_set_id = $requirement['item_set_id'] ?? 0;
        $range_from = $requirement['range_from'] ?? 0;
        $range_to = $requirement['range_to'] ?? 0;
        if (gettype($item_ids) != 'array'){
            $item_ids = explode(",",$item_ids);
        }

        $item_ids = $array_instance->remove_empty_elements($item_ids);

        if ($range_from or $range_to){
            $skip = $range_from - 1;
            $limit = $range_to - $range_from ;
        }
        $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemBarcodeView());
        $join_sql = "";
        if ($item_set_mode){
            $join_sql .= "
            left join item_set_units on item_set_units.item_id =  items.item_id 
            left join item_sets on item_sets.id = item_set_units.item_set_id 
            ";
            $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemBarcodeSetView());
        }
        $sql = " 
        
        left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id  
        left join tags as group_tag on group_tag.id = items.group_id 
        left join tags as category_tag on category_tag.id = items.category_id 
        $join_sql
        
        
         where items.id > :initial
        ";


        $sql_data = array(
            ":initial" => 0
        );



        if ($item_ids){
            $join_item_ids = $this->assistant->crud->sql_in_maker($item_ids);
            $sql .= " and items.item_id in($join_item_ids) ";
        }

        if ($brand){
            $sql .= " and items.brand_id = :brand_id ";
            $sql_data[':brand_id'] = $brand;
        }
        if ($category){
            $sql .= " and items.category_id = :category_id ";
            $sql_data[':category_id'] = $category;
        }
        if ($group){
            $sql .= " and items.group_id = :group_id ";
            $sql_data[':group_id'] = $group;
        }



        if ($active_status == 2){
            $sql .= " and items.active != :active";
            $sql_data[':active'] = 2;
        }
        else{
            $sql .= " and items.active = :active";
            $sql_data[':active'] = $active_status;
        }

        if ($item_set_mode){
            if ($item_set_id){
                $sql .= " and item_set_units.item_set_id = :item_set_id";
                $sql_data[':item_set_id'] = $item_set_id;
            }

            $sql .= " group by items.item_id ";
        }

        if ($limit){
            $sql .= " limit $skip,$limit ";
        }

        $debugger->data = $this->assistant->crud->retriever("items",$columns,$sql,$sql_data,true);

        $item_ids = array();
        $code_generator = new EncryptAction();
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['rack'] = "";
            $debugger->data[$index]['parts_number'] = (new ArrayAction())->remove_empty_elements(explode(",",$item['parts_number']));
            $debugger->data[$index]['parts_number'] = join(", ",$debugger->data[$index]['parts_number']);
            if ($this->settings->item_additional_fields['barcode']['active']){
                $debugger->data[$index]['barcode_blob'] = "";
                if ($item['barcode'] and !$barcode_zip){
                    $debugger->data[$index]['barcode_blob'] = $code_generator->barcode_generator($item['barcode']);

                }
            }
            elseif ($this->settings->item_additional_fields['qrcode']['active']){
                $debugger->data[$index]['qrcode_blob'] = "";
                if ($item['qrcode'] and !$barcode_zip){
                    $debugger->data[$index]['qrcode_blob'] = $code_generator->qrcode_generator($item['qrcode']);

                }
            }
            
            
            $item_ids[] = $item['item_id'];
        }


        $racks = array();
        if ($this->item_additional_fields['rack']['active']){
            $racks = (new Rack($this->assistant->crud->connection))->get_multiple_item_racks($item_ids);
        }

        if ($this->item_additional_fields['rack']['active']){
            foreach ($debugger->data as $index => $item){
                if ($this->item_additional_fields['rack']['active']) {
                    $rack_names = array();
                    $filter = $array_instance->query_in_array($racks, array(
                        "item_id" => $item['item_id']
                    ), true);
                    foreach ($filter as $rack) {
                        $rack_names[] = $rack['rack_name'];
                    }
                    if (!$rack_names) {
                        $rack_names[] = "Uncategorized";
                    }
                    $rack = join(", ", $rack_names);
                    $debugger->data[$index]['rack'] = $rack;
                }
            }
        }



        $debugger->status = 1;
        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $item_ids ? 0 : 1);

        return $debugger;
    }


    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $enrolment_data = $requirement['enrolment_data'] ?? 0;

        $data_table = new DataTable("items");
        try{
            if ($this->item_additional_fields['brand']['active'] and $data_table->is_column_exist('brand')){
                $data_table->column_update("brand","brand_tag.tag");
            }
            if ($this->item_additional_fields['category']['active'] and $data_table->is_column_exist('category')){
                $data_table->column_update("category","category_tag.tag");
            }
            if ($this->item_additional_fields['group']['active'] and $data_table->is_column_exist('group_name')){
                $data_table->column_update("group_name","group_tag.tag");
            }
            

            if ($this->item_additional_fields['rack']['active'] and $data_table->is_column_exist('rack')){
                $data_table->column_update("rack","rack_tag.tag");
            }

            
            if ($this->item_additional_fields['size']['active'] and $data_table->is_column_exist('size')) {
                $data_table->column_update("size", "size_tag.tag");
            }
            
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());

        }

        $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemDataTableView());
        if ($enrolment_data){
            $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemDataTableEnrolmentView());
        }

        $join = "";

        $join .= "
            left join item_racks on item_racks.item_id = items.item_id 
            left join tags as rack_tag on rack_tag.id = item_racks.rack_id 
            ";

        $join .= "
            left join item_sizes on item_sizes.item_id = items.item_id 
            left join tags as size_tag on size_tag.id = item_sizes.size_id 
            ";

        $sql = " left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join tags as group_tag on group_tag.id = items.group_id 
        left join tags as category_tag on category_tag.id = items.category_id 
        
        $join
        ";

        if ($enrolment_data){
            $sql .= " left join branch_items on branch_items.item_id = items.item_id and branch_items.branch_id ='".$this->assistant->client->logged_branch_id()."' ";
        }
        $sql .= "where  items.active != :delete ";
        if ($data_table->like_sql){
            $sql .= " and $data_table->like_sql";
        }

        $sql .= " group by items.item_id $data_table->order_sql ";
        $data = array(
            ":delete" => 2,
        );
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);

        $item_ids = array();
        foreach ($debugger->data['data'] as $item){
            $item_ids[] = $item['item_id'];

        }
        $racks = array();
        $sizes = array();
        if ($this->item_additional_fields['rack']['active']){
            $racks = (new Rack($this->assistant->crud->connection))->get_multiple_item_racks($item_ids);
        }

        if ($this->item_additional_fields['size']['active']){
            $sizes = (new ItemSize($this->assistant->crud->connection))->get_multiple_item_sizes($item_ids,1);
        }


        if ($this->item_additional_fields['rack']['active'] or $this->item_additional_fields['size']['active'] ){


            foreach ($debugger->data['data'] as $index => $item){

                if ($this->item_additional_fields['rack']['active']) {
                    $rack_names = array();
                    $filter = $array_instance->query_in_array($racks, array(
                        "item_id" => $item['item_id']
                    ), true);
                    foreach ($filter as $rack) {
                        $rack_names[] = $rack['rack_name'];
                    }
                    if (!$rack_names) {
                        $rack_names[] = "Uncategorized";
                    }
                    $rack = join(", ", $rack_names);
                    $debugger->data['data'][$index]['rack'] = $rack;
                }

                
                if ($this->item_additional_fields['size']['active']) {
                    $size_names = array();
                    $filter = $array_instance->query_in_array($sizes, array(
                        "item_id" => $item['item_id']
                    ), true);
                    foreach ($filter as $size) {
                        $size_names[] = $size['size'];
                    }
                    if (!$size_names) {
                        $size_names[] = "";
                    }
                    $size = join(", ", $size_names);
                    $debugger->data['data'][$index]['size'] = $size;
                }
                

            }
        }

        $debugger->status = 1;
        return $debugger;

    }

    public function items_basic_data($item_ids){
        $join_item_ids = $this->assistant->crud->sql_in_maker($item_ids);
        $sql = "left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id 
         where items.item_id in($join_item_ids)";
        $sql_data = array();
        $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemBasicView());

        return $this->assistant->crud->retriever("items",$columns,$sql,$sql_data,true);
    }

    public function get_style_tags(){
        $debugger = new Debugger();
        $sql = "
         where items.active = :active and items.style != :empty group by items.style";
        $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemStyleTags());

        $debugger->data = $this->assistant->crud->retriever("items",$columns,$sql,array(
            ":active" => 1,
            ":empty" => "",
        ),true);

        $debugger->status = 1;
        return $debugger;
    }

    public function new_qrcode(){
        $debugger = new Debugger();
        try{
            $name = "71";
            $last_update_instance = new LastUpdate($this->assistant->crud->connection);
            $last_update_instance->update_properties('item_qrcode',$name);
            $next_amount = intval($last_update_instance->value) + 1;
            $serial = str_pad($next_amount,7,0,STR_PAD_LEFT); //10 digit

            $last_update_instance->value = $next_amount;
            $last_update_instance->assign();
            $debugger->data = $name.$serial;
            $debugger->status = 1;
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }
        return $debugger;




    }

    public function estimate_items($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();
        $inventory_type_recommended_tags = (new ItemInventoryType())->recommended_tags;
        $search_keyword = $requirement['search_keyword'] ?? '';
        $search_keyword = trim($search_keyword);
        $item_ids = $requirement['item_ids'] ?? '';
        $branch_id = $requirement['branch_id'] ?? '';
        $inventory_type = $requirement['inventory_type'] ?? '';
        $clone_view = $requirement['clone_view'] ?? '';
        if (gettype($item_ids) != 'array'){
            $item_ids = explode(",",$item_ids);
        }

        $item_ids = $array_instance->remove_empty_elements($item_ids);

        $sql = " 
        left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id 
        
        left join item_inventory_types on item_inventory_types.item_id = items.item_id and item_inventory_types.active = '1'
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
       
        left join tags as brand_tag on brand_tag.id = items.brand_id  
        left join tags as group_tag on group_tag.id = items.group_id 
        left join tags as category_tag on category_tag.id = items.category_id 
         where items.active = :active and 
        (
        items.name like :name_keyword or 
        items.code like :code_keyword or 
        items.barcode like :barcode_keyword or
        brand_tag.tag like :brand_keyword or 
        group_tag.tag like :group_keyword or 
        category_tag.tag like :category_keyword or
        items.parts_number like :part_keyword 
        ) 
        ";


        $sql_data = array(
            ":active" => 1,
            ":name_keyword" => "%".$search_keyword."%",
            ":code_keyword" => "%".$search_keyword."%",
            ":barcode_keyword" => "%".$search_keyword."%",
            ":brand_keyword" => "%".$search_keyword."%",
            ":group_keyword" => "%".$search_keyword."%",
            ":category_keyword" => "%".$search_keyword."%",
            ":part_keyword" => "%".$search_keyword."%",
        );

        if ($item_ids){
            $join_item_ids = $this->assistant->crud->sql_in_maker($item_ids);
            $sql .= " and items.item_id in($join_item_ids) ";
        }

        if ($inventory_type){
            $sql .= " and inventory_type_tag.tag = :inventory_type ";
            $sql_data[':inventory_type'] = $inventory_type_recommended_tags[$inventory_type];
        }

        $sql .= " group by items.item_id limit $skip,$limit ";

        $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemSelectizeView());
        if ($clone_view){
            $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemSelectizeCloneView());

        }
        $debugger->data = $this->assistant->crud->retriever("items",$columns,$sql,$sql_data,true);

        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['selling_price'] = $this->assistant->number->amount($item['selling_price']);
            $debugger->data[$index]['purchase_price'] = $this->assistant->number->amount($item['purchase_price']);
        }

        $search_item_ids = array();
        foreach ($debugger->data as $item) {
            $search_item_ids[] = $item['item_id'];

        }

        $racks = array();
        if ($this->item_additional_fields['rack']['active']){
            $racks = (new Rack($this->assistant->crud->connection))->get_multiple_item_racks($search_item_ids);
        }
        $items_sizes = array();
        if ($this->item_additional_fields['size']['active']) {
            $size_instance = new ItemSize($this->assistant->crud->connection);
            $items_sizes = $size_instance->get_multiple_item_sizes($search_item_ids);
        }

        $items_inventory_types = array();
        if ($this->manufacture) {
            $inventory_type_instance = new ItemInventoryType($this->assistant->crud->connection);
            $items_inventory_types = $inventory_type_instance->get_multiple_item_inventory_types($search_item_ids);
        }


        if ($clone_view) {
            foreach ($debugger->data as $index => $item) {
                $debugger->data[$index]['selling_price'] = $this->assistant->number->amount($item['selling_price']);
                $debugger->data[$index]['purchase_price'] = $this->assistant->number->amount($item['purchase_price']);

            }
        }


        if ($this->item_additional_fields['size']['active']) {
            foreach ($search_item_ids as $index => $item_id) {
                $debugger->data[$index]['sizes'] = $array_instance->query_in_array($items_sizes, array(
                    "item_id" => $item_id
                ), true);
            }
        }

        if ($this->manufacture) {
            foreach ($search_item_ids as $index => $item_id) {
                $debugger->data[$index]['inventory_types'] = $array_instance->query_in_array($items_inventory_types, array(
                    "item_id" => $item_id
                ), true);
            }
        }



        if ($this->item_additional_fields['rack']['active']){
            foreach ($debugger->data as $index => $item){
                $debugger->data[$index]['racks'] = $array_instance->query_in_array($racks, array(
                    "item_id" => $item['item_id']
                ), true);
            }
        }




        $debugger->status = 1;
        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $item_ids ? 0 : 1);

        return $debugger;
    }
    public function item_keywords($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $search_keyword = $requirement['search_keyword'] ?? '';
        $category_id = $requirement['category_id'] ?? '';
        $search_keyword = trim($search_keyword);


        $sql = " 
         where items.active = :active and 
        (
        items.name like :name_keyword
        ) 
        ";


        $sql_data = array(
            ":active" => 1,
            ":name_keyword" => "%".$search_keyword."%",
        );

        if ($category_id){
            $sql .= " and items.category_id = :category_id ";
            $sql_data[':category_id'] = $category_id;
        }


        $sql .= " group by items.name limit $skip,$limit ";

        $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemSearchKeyword());
        $debugger->data = $this->assistant->crud->retriever("items",$columns,$sql,$sql_data,true);

        $debugger->status = 1;

        return $debugger;
    }

    public function items_with_stock_value($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();

        $accounts_mask_instance = new AccountsMask($this->assistant->crud->connection);
        $inventory_account = $accounts_mask_instance->get_mask_account_id("inventory",$accounts_mask_instance->get_accounts_mask_list($this->settings->business_type_id));
        $stock_account = $accounts_mask_instance->get_mask_account_id("stock",$accounts_mask_instance->get_accounts_mask_list($this->settings->stock_business_type_id));


        $search_keyword = $requirement['search_keyword'] ?? '';
        $search_keyword = trim($search_keyword);
        $item_ids = $requirement['item_ids'] ?? '';
        $branch_id = $requirement['branch_id'] ?? '';
        $category = $requirement['category'] ?? '';
        $group = $requirement['group'] ?? '';
        $brand = $requirement['brand'] ?? '';
        $size = $requirement['size'] ?? '';
        $inventory_type = $requirement['inventory_type'] ?? '';
        $active_status = $requirement['active_status'] ?? 1;
        $stock_sort_order = $requirement['stock_sort_order'] ?? "";
        $alert_type = $requirement['alert_type'] ?? "";
        $amount_type = $requirement['amount_type'] ?? "all";
        $batch_type = $requirement['batch_type'] ?? "all";
        $start_date = $requirement['start_date'] ?? "";
        $end_date = $requirement['end_date'] ?? "";
        $report_type = $requirement['report_type'] ?? "";
        $estimate_expire_date = $requirement['estimate_expire_date'] ?? "";
        if (gettype($item_ids) != 'array'){
            $item_ids = explode(",",$item_ids);
        }


        $item_ids = $array_instance->remove_empty_elements($item_ids);
        $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemStockValueView());

        $join_sql = "";

        $size_join_sql = "
        left join branch_item_sizes on branch_item_sizes.branch_item_id = branch_items.branch_item_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
            
        ";

        $inventory_type_join_sql = "
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_id = branch_items.branch_item_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
       
            
        ";

        $combined_stock_join_sql = "
        left join combined_additional_stocks on 
        combined_additional_stocks.branch_item_id = branch_items.branch_item_id and 
        combined_additional_stocks.size_id = branch_item_sizes.item_size_id and 
        combined_additional_stocks.inventory_type_id = branch_item_inventory_types.item_inventory_type_id 
       
        ";

        if ($report_type == "Summery"){
            $this->item_additional_fields['size']['active'] = 0;
            $this->item_additional_fields['batch']['active'] = 0;
            $this->manufacture = 0;

        }




        if ($this->item_additional_fields['size']['active']){
            $join_sql .= $size_join_sql;
            $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemSizeStockValueView());
        }

        if ($this->manufacture){
            $join_sql .= $inventory_type_join_sql;
            $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemInventoryTypeStockValueView());

        }

        if ($this->item_additional_fields['size']['active'] and $this->manufacture){
            $join_sql .= $combined_stock_join_sql;
            $columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemSizeAndInventoryTypeStockValueView());

        }




        if ($this->item_additional_fields['size']['active'] and $this->manufacture){
            $join_sql .= "
             
            left join accounts_last_updates as stock_update on stock_update.service_id = branch_items.branch_item_id and 
            stock_update.account_id = :stock_account_id and stock_update.branch_id = branch_items.branch_id and 
            stock_update.additional_service_id = combined_additional_stocks.combined_stock_id and stock_update.connector_id = '' and stock_update.user_id = ''   
            
            left join accounts_last_updates as value_stock_update on value_stock_update.service_id = branch_items.branch_item_id and 
            value_stock_update.account_id = :value_stock_account_id and value_stock_update.branch_id = branch_items.branch_id and 
            value_stock_update.additional_service_id = combined_additional_stocks.combined_stock_id and value_stock_update.connector_id = '' and value_stock_update.user_id = ''   
           
            ";
        }

        elseif ($this->item_additional_fields['size']['active']){
            $join_sql .= "
            
            left join accounts_last_updates as stock_update on stock_update.service_id = branch_items.branch_item_id and 
            stock_update.account_id = :stock_account_id and stock_update.branch_id = branch_items.branch_id and 
            stock_update.additional_service_id = branch_item_sizes.branch_item_size_id and stock_update.connector_id = '' and stock_update.user_id = ''   
            
            left join accounts_last_updates as value_stock_update on value_stock_update.service_id = branch_items.branch_item_id and 
            value_stock_update.account_id = :value_stock_account_id and value_stock_update.branch_id = branch_items.branch_id and 
            value_stock_update.additional_service_id = branch_item_sizes.branch_item_size_id and value_stock_update.connector_id = '' and value_stock_update.user_id = ''   
                
            ";

        }
        elseif ($this->manufacture){
            $join_sql .= "
            left join accounts_last_updates as stock_update on stock_update.service_id = branch_items.branch_item_id and 
            stock_update.account_id = :stock_account_id and stock_update.branch_id = branch_items.branch_id and 
            stock_update.additional_service_id = branch_item_inventory_types.branch_item_inventory_type_id and stock_update.connector_id = '' and stock_update.user_id = ''   
            
            left join accounts_last_updates as value_stock_update on value_stock_update.service_id = branch_items.branch_item_id and 
            value_stock_update.account_id = :value_stock_account_id and value_stock_update.branch_id = branch_items.branch_id and 
            value_stock_update.additional_service_id = branch_item_inventory_types.branch_item_inventory_type_id and value_stock_update.connector_id = '' and value_stock_update.user_id = ''   
                    
            
            ";
        }

        else if (!$this->item_additional_fields['size']['active'] and !$this->manufacture){
            $join_sql .= "
            left join accounts_last_updates as stock_update on stock_update.service_id = branch_items.branch_item_id and 
            stock_update.account_id = :stock_account_id and stock_update.branch_id = branch_items.branch_id and 
            stock_update.additional_service_id = '' and stock_update.connector_id = '' and stock_update.user_id = ''   
            
            left join accounts_last_updates as value_stock_update on value_stock_update.service_id = branch_items.branch_item_id and 
            value_stock_update.account_id = :value_stock_account_id and value_stock_update.branch_id = branch_items.branch_id and 
            value_stock_update.additional_service_id = '' and value_stock_update.connector_id = '' and value_stock_update.user_id = ''   
            
        
            ";
        }

        if ($this->item_additional_fields['batch']['active']){
            $join_sql .= "
            left join document_base_stocks on document_base_stocks.branch_item_id = branch_items.branch_item_id 
            
            ";
            if ($this->item_additional_fields['size']['active'] and $this->manufacture){
                $join_sql .= " and combined_additional_stocks.combined_stock_id = document_base_stocks.additional_stock_id ";
            }
            elseif ($this->manufacture){
                $join_sql .= " and branch_item_inventory_types.branch_item_inventory_type_id = document_base_stocks.additional_stock_id ";

            }
            elseif ($this->item_additional_fields['size']['active']){
                $join_sql .= " and branch_item_sizes.branch_item_size_id = document_base_stocks.additional_stock_id ";

            }

            $join_sql .= " left join item_batches on item_batches.id = document_base_stocks.batch ";


            $batch_columns = $this->assistant->crud->columns_by_model(new App\Item\Model\ItemBatchStockValueView());

            $columns = array_merge(explode(",",$columns),explode(",",$batch_columns));
            $columns = join(",",$array_instance->remove_empty_elements($columns));

//            $this->assistant->print_line($columns);
        }



        $sql = " left join branch_items on branch_items.item_id = items.item_id
        left join item_stock_alerts on item_stock_alerts.branch_item_id = branch_items.branch_item_id 
        $join_sql
        
        left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id  
        left join tags as group_tag on group_tag.id = items.group_id 
        left join tags as category_tag on category_tag.id = items.category_id 
        
        
        
         where branch_items.active = :assign_active 
        ";


        $sql_data = array(
            ":assign_active" => 1,

            ":stock_account_id" => $stock_account,
            ":value_stock_account_id" => $inventory_account,
        );



        if ($item_ids){
            $join_item_ids = $this->assistant->crud->sql_in_maker($item_ids);
            $sql .= " and items.item_id in($join_item_ids) ";
        }


        if ($branch_id){
            $sql .= " and branch_items.branch_id = :branch_id ";
            $sql_data[':branch_id'] = $branch_id;
        }

        if ($brand){
            $sql .= " and items.brand_id = :brand_id ";
            $sql_data[':brand_id'] = $brand;
        }
        if ($category){
            $sql .= " and items.category_id = :category_id ";
            $sql_data[':category_id'] = $category;
        }
        if ($group){
            $sql .= " and items.group_id = :group_id ";
            $sql_data[':group_id'] = $group;
        }

        if ($size){
            $sql .= " and item_sizes.size_id = :size_id ";
            $sql_data[':size_id'] = $size;
        }

        if ($inventory_type){
            $sql .= " and item_inventory_types.inventory_type_id = :inventory_type_id ";
            $sql_data[':inventory_type_id'] = $inventory_type;
        }

        if ($active_status == 2){
            $sql .= " and items.active != :active";
            $sql_data[':active'] = 2;
        }
        else{
            $sql .= " and items.active = :active";
            $sql_data[':active'] = $active_status;
        }

        if ($this->item_additional_fields['size']['active']){
            $sql .= " and item_sizes.active = :size_active";
            $sql_data[':size_active'] = 1;
        }

        if ($this->manufacture){
            $sql .= " and item_inventory_types.active = :inventory_type_active";
            $sql_data[':inventory_type_active'] = 1;

        }

        if ($this->item_additional_fields['batch']['active']){
            if ($start_date){
                $sql .= " and document_base_stocks.expire_date >= :start_date ";
                $sql_data[':start_date'] = $start_date;

            }

            if ($end_date){
                $sql .= " and document_base_stocks.expire_date <= :end_date ";
                $sql_data[':end_date'] = $end_date;

            }
            if ($estimate_expire_date){
                $sql .= " and document_base_stocks.expire_date <= :estimate_expire_date and document_base_stocks.expire_date != :expire_blank_date ";
                $sql_data[':estimate_expire_date'] = $estimate_expire_date;
                $sql_data[':expire_blank_date'] = "0000-00-00";

            }


        }

        $group_by_sql = " ";

        if ($this->manufacture and $this->item_additional_fields['size']['active']) {
            $group_by_sql = " group by items.item_id,item_inventory_types.id,item_sizes.id";
        }
        else{
            if ($this->item_additional_fields['size']['active']) {
                $group_by_sql = " group by items.item_id,item_sizes.id";
            }
            elseif ($this->manufacture) {
                $group_by_sql = " group by items.item_id,item_inventory_types.id";
            }
            else{
                $group_by_sql = "  group by items.item_id ";
            }
        }

        if ($this->item_additional_fields['batch']['active']){
            $group_by_sql .= ",document_base_stocks.batch";
        }

        $sql .= " $group_by_sql  having total_assigned > 0 ";



        if ($alert_type == 'short' ){
            $sql .= " and total_stock < stock_alert_min ";

        }
        elseif ($alert_type == 'excess' ){
            $sql .= " and total_stock > stock_alert_max ";

        }

        if (!$this->item_additional_fields['batch']['active']) {

            if ($amount_type == 'zero') {
                $sql .= " and total_stock = :zero";
                $sql_data[':zero'] = 0;
            } else if ($amount_type == 'without_zero') {
                $sql .= " and total_stock > :zero";
                $sql_data[':zero'] = 0;
            }
        }
        else{
            if ($amount_type == 'zero') {
                $sql .= " and document_base_total_stock = :zero";
                $sql_data[':zero'] = 0;
            } else if ($amount_type == 'without_zero') {
                $sql .= " and document_base_total_stock > :zero";
                $sql_data[':zero'] = 0;
            }
        }

        if ($limit){
            $sql .= " limit $skip,$limit ";
        }

//        $this->assistant->print_array($sql);

        $debugger->data = $this->assistant->crud->retriever("items",$columns,$sql,$sql_data,true);

        $item_ids = array();
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['total_stock'] = $this->assistant->number->amount($item['total_stock']);
            $debugger->data[$index]['total_stock_value'] = $this->assistant->number->amount($item['total_stock_value']);
            $debugger->data[$index]['stock_alert_show'] = 0;
            if ($branch_id){
                if ($item['stock_alert_min'] and $item['total_stock'] < $item['stock_alert_min']){
                    $debugger->data[$index]['stock_alert_show'] = "Short";
                }
                elseif ($item['stock_alert_max'] and $item['total_stock'] > $item['stock_alert_max']){
                    $debugger->data[$index]['stock_alert_show'] = "Excess";
                }
            }
            else{
                $debugger->data[$index]['stock_alert_show'] = "N/A";
            }


            $item_ids[] = $item['item_id'];
        }



        $debugger->status = 1;
        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $item_ids ? 0 : 1);

        return $debugger;
    }

    public function generate_url_name(){
        $url_name = (new StringAction())->substr_word((new StringAction())->clear_unwanted_character($this->name),200);
        $last_update_instance = new LastUpdate($this->assistant->crud->connection);

        $last_update_instance->update_properties("item_url_name",$url_name,"","");
        $next_amount = intval($last_update_instance->value) + 1;
        $last_update_instance->value = $next_amount;

        $this->url_name = $url_name .($next_amount > 1 ? "-".$next_amount : '');
        $last_update_instance->assign();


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

            if ($this->item_additional_fields['barcode']['unique']){
                if ($this->is_barcode_exist()){
                    $debugger_instance->add_message("Barcode exist");
                }
            }

            if ($this->item_additional_fields['style']['unique']) {
                if ($this->is_style_exist()) {
                    $debugger_instance->add_message("Style exist");
                }
            }
            if ($this->item_additional_fields['code']['unique']) {
                if ($this->is_code_exist()) {
                    $debugger_instance->add_message("Item Code exist");
                }
            }
            if ($this->item_additional_fields['model_number']['unique']) {
                if ($this->is_model_number_exist()) {
                    $debugger_instance->add_message("Model number exist");
                }
            }
            
        
            
            if ($this->item_additional_fields['qrcode']['unique']) {
                if ($this->is_qrcode_exist()) {
                    $debugger_instance->add_message("Qrcode exist");
                }
            }

            $image_upload = $this->save_image();
            if (!$image_upload->status){
                $debugger_instance->merge_issues_from_other($image_upload);
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                $id_maker_instance = new IdMaker($this->assistant->crud->connection);
                $member_id_maker_instance = new MemberIdMaker($this->assistant->crud->connection);

                /// make item id
                $id_maker_instance->create('item',$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_device());
                $this->item_id = $id_maker_instance->generated_id;

                // make member id
                $member_id_maker_instance->create('item',$this->assistant->client->logged_user_row_id(),$this->assistant->client->logged_user_device());
                $this->member_id = $member_id_maker_instance->generated_id;

                //save unit
                $this->save_unit();

                if ($this->item_additional_fields['rack']['active']) {
                    //save rack
                    $this->save_rack();
                }

                if ($this->settings->ecommerce || $this->settings->item_additional_fields['extra_image']['active']){
                    // save more image preview
                    $image_upload = $this->save_images("images",$this->item_id,"Item preview");
                    if (!$image_upload->status){
                        $debugger_instance->merge_issues_from_other($image_upload);
                    }
                }



                //save branch item
                $this->add_to_branch();

                if ($this->item_additional_fields['size']['active']) {
                    //save size
                    $this->save_item_size();
                    //save branch item size
                    $this->assign_branch_item_size();
                }
                if ($this->manufacture){
                    //save inventory_type
                    $this->save_item_inventory_type();
                    //save branch item inventory_type
                    $this->assign_branch_item_inventory_type();
                }

                if ($this->manufacture and $this->item_additional_fields['size']['active']){
                    $this->assign_combined_additional_stock();
                }

                if ($this->item_additional_fields['stock_alert']['active']) {
                    //save stock alert
                    $this->save_stock_alert();
                }

                
                
                $this->generate_url_name();
                
                //save item
                $this->assistant->crud->creator("items",$this->assistant->crud->prepare_insert_data($this->model,$this));
                
                $this->auto_stock_import();

                $debugger_instance->data['member_id'] = $this->member_id;
                $debugger_instance->add_property('member_id',$this->member_id);
                $debugger_instance->add_property('item_id',$this->item_id);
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
    public function update(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }

            // যেহেতু edit request তাই Form data এর মধ্যে item_id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['item_id'] ?? $this->item_id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            if ($this->item_additional_fields['barcode']['unique']) {
                if ($this->is_barcode_exist()) {
                    $debugger_instance->add_message("Barcode exist");
                }
            }
            if ($this->item_additional_fields['code']['unique']) {
                if ($this->is_code_exist()) {
                    $debugger_instance->add_message("Item Code exist");
                }
            }
            if ($this->item_additional_fields['model_number']['unique']) {
                if ($this->is_model_number_exist()) {
                    $debugger_instance->add_message("Model number exist");
                }
            }
            if ($this->item_additional_fields['style']['unique']) {
                if ($this->is_style_exist()) {
                    $debugger_instance->add_message("Style exist");
                }
            }
            if ($this->item_additional_fields['qrcode']['unique']) {
                if ($this->is_qrcode_exist()) {
                    $debugger_instance->add_message("Qrcode exist");
                }
            }

            $image_upload = $this->save_image();
            if (!$image_upload->status){
                $debugger_instance->merge_issues_from_other($image_upload);
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                /// update default unit name
                $this->update_default_unit();

                if ($this->item_additional_fields['rack']['active']) {
                    //delete before racks
                    (new Rack($this->assistant->crud->connection))->delete_racks($this->item_id);
                    //save rack
                    $this->save_rack();
                }


                if ($this->settings->ecommerce || $this->settings->item_additional_fields['extra_image']['active']){

                    // save more image preview
                    $image_upload = $this->save_images("images",$this->item_id,"Item preview");
                    if (!$image_upload->status){
                        $debugger_instance->merge_issues_from_other($image_upload);
                    }
                }


                // assign branch item
                $this->assign_to_branch();

                if ($this->item_additional_fields['size']['active']) {
                    //save size
                    $this->save_item_size();
                    //save branch item size
                    $this->assign_branch_item_size();

                }

                if ($this->manufacture){
                    //save inventory_type
                    $this->save_item_inventory_type();
                    //save branch item inventory_type
                    $this->assign_branch_item_inventory_type();
                }

                if ($this->manufacture and $this->item_additional_fields['size']['active']){
                    $this->assign_combined_additional_stock();
                }

                if ($this->item_additional_fields['stock_alert']['active']) {
                    //clear before stock alert data
                    (new StockAlert($this->assistant->crud->connection))->delete_stock_alerts($this->item_id);
                    //save stock alert
                    $this->save_stock_alert();
                }

                if (!$this->url_name){
                    $this->generate_url_name();
                }


                //update item
                $sql = "where item_id = :item_id ";
                $this->assistant->crud->modifier("items",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array('time')),
                    "condition_data" => array(
                        ":item_id" => $this->item_id
                    )
                ));

                $debugger_instance->data['item_id'] = $this->item_id;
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
    public function save_unit(){
        $unit_instance =  new Unit($this->assistant->crud->connection);
        //save unit
        $unit_instance->unit_name = $this->unit_name;
        $unit_instance->item_id = $this->item_id;
        $unit_instance->unit_amount = 1;
        $unit_instance->create();
        $this->default_unit_id = $unit_instance->id;
        return true;
    }
    public function save_rack(){
        $rack_instance =  new Rack($this->assistant->crud->connection);
        //save rack
        foreach ($this->rack_ids as $rack_id){
            $rack_instance->rack_id = $rack_id;
            $rack_instance->item_id = $this->item_id;
            $rack_instance->create();
        }

        return true;
    }

    public function save_stock_alert(){
        $stock_alert_instance =  new StockAlert($this->assistant->crud->connection);
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        $branch_items = $branch_item_instance->get_branch_items_multiple_branch($this->item_id,$_REQUEST['branch_id'] ?? array());

        $array_instance = new ArrayAction();
        //save stock_alert
        foreach (($_REQUEST['branch_id'] ?? array()) as $index => $branch_id){
            $branch_item = $array_instance->query_in_array($branch_items,array(
                "branch_id" => $branch_id,
                "item_id" => $this->item_id
            ));
            if ($branch_item and ($_REQUEST['min_quantity'][$index] or $_REQUEST['max_quantity'][$index])){
                $stock_alert_instance->branch_item_id = $branch_item['branch_item_id'];
                $stock_alert_instance->item_id = $this->item_id;
                $stock_alert_instance->min = $_REQUEST['min_quantity'][$index] ? $_REQUEST['min_quantity'][$index] : 0;
                $stock_alert_instance->max = $_REQUEST['max_quantity'][$index] ? $_REQUEST['max_quantity'][$index] : 0;
                $stock_alert_instance->create();
            }

        }

        return true;
    }
    

    public function save_item_size(){
        $array_instance = new ArrayAction();
        $item_size_instance =  new ItemSize($this->assistant->crud->connection);
        $before_sizes = $item_size_instance->get_item_sizes($this->item_id,0);
        $new_sizes = array();
        $updatable_sizes = array();

        $item_size_instance->delete_item_sizes($this->item_id);


        foreach ($this->size_ids as $item_size_id){
            if (!$array_instance->query_in_array($before_sizes,array("size_id" => $item_size_id))){
                $new_sizes[] = $item_size_id;
            }
            else{
                $updatable_sizes[] = $item_size_id;
            }
        }

        //save new item_size
        foreach ($new_sizes as $item_size_id){
            $item_size_instance->size_id = $item_size_id;
            $item_size_instance->item_id = $this->item_id;
            $item_size_instance->create();
        }

        //update item_size
        foreach ($updatable_sizes as $item_size_id){
            $item_size_instance->active_item_size($item_size_id,$this->item_id);
        }

        return true;
    }
    
    public function save_item_inventory_type(){
        $array_instance = new ArrayAction();
        $item_inventory_type_instance =  new ItemInventoryType($this->assistant->crud->connection);
        $before_inventory_types = $item_inventory_type_instance->get_item_inventory_types($this->item_id,0);
        $recommended_tags = array_values($item_inventory_type_instance->recommended_tags);
        $new_inventory_types = array();
        $updatable_inventory_types = array();

        $item_inventory_type_instance->delete_item_inventory_types($this->item_id);


        $tags_information = (new Tag($this->assistant->crud->connection))->get_list_by_tag_ids($this->inventory_type_ids);


        foreach ($this->inventory_type_ids as $item_inventory_type_id){
            if (!$array_instance->query_in_array($before_inventory_types,array("inventory_type_id" => $item_inventory_type_id))){
                $new_inventory_types[] = $item_inventory_type_id;
            }
            else{
                $updatable_inventory_types[] = $item_inventory_type_id;
            }

            $tag_info = $array_instance->query_in_array($tags_information,array(
                "id" => $item_inventory_type_id
            ));
            if ($tag_info){

                $index_number = $array_instance->index_number_in_list($recommended_tags,$tag_info['tag']);
                if (!strlen($index_number)){
                    throw new Exception("Invalid tags! Valid tags in (".join(", ",$recommended_tags).")");
                }
            }
            else{
                throw new Exception("Tag not found");
            }
        }

        //save new item_inventory_type
        foreach ($new_inventory_types as $item_inventory_type_id){
            $item_inventory_type_instance->inventory_type_id = $item_inventory_type_id;
            $item_inventory_type_instance->item_id = $this->item_id;
            $item_inventory_type_instance->create();
        }

        //update item_inventory_type
        foreach ($updatable_inventory_types as $item_inventory_type_id){
            $item_inventory_type_instance->active_item_inventory_type($item_inventory_type_id,$this->item_id);
        }

        return true;
    }
    
    

    public function update_default_unit(){
        $unit_instance =  new Unit($this->assistant->crud->connection);
        $unit_instance->id = $this->default_unit_id;
        $unit_instance->unit_name = $this->unit_name;
        $unit_instance->unit_amount = 1;
        //update unit
        $unit_instance->update();
        return true;
    }

    public function add_to_branch(){
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        foreach ($this->assignable_branches as $branch_id){
            $branch_item_instance->branch_id = $branch_id;
            $branch_item_instance->item_id = $this->item_id;
            // save branch item
            $branch_item_instance->add();

        }


        return true;

    }

    
    public function auto_stock_import(){
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
    

        $this->settings->update_auto_stock_import_property();

        if($this->settings->auto_stock_import['active']){

            foreach ($this->assignable_branches as $branch_id){
               


                // $this->assistant->print_line($this->item_id);

                $_REQUEST['item_unit'] = $this->default_unit_id;
                $_REQUEST['item_id'] = $this->item_id;
                $_REQUEST['branch_id'] = $branch_id;
                $_REQUEST['price'] = 0;
                $_REQUEST['date'] = date("Y-m-d");
                $_REQUEST['quantity'] = $this->settings->auto_stock_import['stock_amount'];
                
                $save_account = $branch_item_instance->stock_increment();
                if (!$save_account->status){
                    throw new Exception(join(",",array_merge(
                        $save_account->errors,$save_account->messages
                    )));
                }


            }
        }
        




        return true;

    }



    public function assign_to_branch(){
        $branch_item_instance = new BranchItem($this->assistant->crud->connection);
        //যেগুলো নাই সেগুলো  Add হবে।
        foreach ($this->assignable_branches as $branch_id){
            $branch_item_instance->update_properties($this->item_id,$branch_id);
            $branch_item_instance->branch_id = $branch_id;
            $branch_item_instance->item_id = $this->item_id;

            // save branch item
            $branch_item_instance->assign();

        }
        /// সবগুলো  Deactive করে দিলাম।
        $branch_item_instance->deactivate_all($this->item_id);

        //যেগুলো  Select  করা হয়েছে শুধু সেগুলোকে Active করে দিলাম
        foreach ($this->assignable_branches as $branch_id){
            //update status
            $branch_item_instance->update_status(1,$this->item_id,$branch_id);

        }
        return true;

    }
    
    public function assign_branch_item_size(){
        $branch_item_size_instance = new BranchItemSize($this->assistant->crud->connection);
        //যেগুলো নাই সেগুলো  Add হবে।
        foreach ($this->assignable_branches as $branch_id){
            $branch_item_size_instance->assign($this->item_id,$branch_id);
        }
        return true;
    }
    
    public function assign_branch_item_inventory_type(){
        $branch_item_inventory_type_instance = new BranchItemInventoryType($this->assistant->crud->connection);
        //যেগুলো নাই সেগুলো  Add হবে।
        foreach ($this->assignable_branches as $branch_id){
            $branch_item_inventory_type_instance->assign($this->item_id,$branch_id);
        }
        return true;
    }

    public function assign_combined_additional_stock(){
        $branch_item_size_instance = new BranchItemSize($this->assistant->crud->connection);
        $branch_item_inventory_type_instance = new BranchItemInventoryType($this->assistant->crud->connection);

        $combined_stock_instance = new CombinedAdditionalStock($this->assistant->crud->connection);



        foreach ($this->assignable_branches as $branch_id){
            $branch_item_sizes = $branch_item_size_instance->get_branch_item_sizes($this->item_id,$branch_id);
            $branch_item_inventory_types = $branch_item_inventory_type_instance->get_branch_item_inventory_types($this->item_id,$branch_id);

            foreach ($branch_item_sizes as $item_size){
                foreach ($branch_item_inventory_types as $inventory_type){
                    $combined_stock_instance->update_properties($this->item_id,$branch_id,$item_size['item_size_id'],$inventory_type['item_inventory_type_id']);
                    $combined_stock_instance->branch_item_id = $item_size['branch_item_id'];
                    $combined_stock_instance->assign();
                }
            }
        }


        //যেগুলো নাই সেগুলো  Add হবে।
        foreach ($this->assignable_branches as $branch_id){
            $branch_item_inventory_type_instance->assign($this->item_id,$branch_id);
        }
        return true;
    }

    



    public function promotion_update($item_id,$status,$start_time="",$end_time="",$promotion_category=""){

        return $this->assistant->crud->modifier("items","where item_id = :item_id",array(
            "updates" => array(
                "promotion_status" => $status,
                "promotion_start_time" => $start_time,
                "promotion_end_time" => $end_time,
                "promotion_category" => $promotion_category,
            ),
            "condition_data" => array(
                ":item_id" => $item_id

            )
        ));
    }

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'item_name' => 'required',
            'vat' => 'required|numeric|positive_number',
            'vat_type' => 'required',
            'selling_price' => 'required|numeric|positive_number',
            'item_unit' => 'required',
            'notification_amount' => 'numeric|positive_number',
            'purchase_price' => 'numeric|positive_number',
            'offer_price' => 'numeric|positive_number',
            'min_quantity.*' => 'numeric|positive_number',
            'max_quantity.*' => 'numeric|positive_number',


            'group_id' => 'required',
            'code' => 'required',
            'barcode' => 'required',
            'qrcode' => 'required',
            'brand' => 'required',
            'model_number' => 'required',
            'bag_size' => 'required',
            'delivery_time' => 'required',
            'style' => 'required',
            'rack_id' => 'required',
            'sizes' => 'required',
            'sizes.*' => 'integer|positive_number|min:1',
            'inventory_types' => 'required',
            'inventory_types.*' => 'integer|positive_number|min:1',
            'expire_day' => 'required|numeric|positive_number',
            'warranty_day' => 'required|integer|positive_number|min:1',
            'feature' => 'required',
        ];

        $rules = array_merge($rules,$update_rules);
        if (isset($_REQUEST['from_document'])){
            unset($rules['group_id']);
        }
        if (!$this->item_additional_fields['rack']['required']) {
            unset($rules['rack_id']);
        }
        if (!$this->item_additional_fields['model_number']['required']) {
            unset($rules['model_number']);
        }
        
        if (!$this->item_additional_fields['bag_size']['required']) {
            unset($rules['bag_size']);
        }

        if (!$this->item_additional_fields['size']['required']) {
            unset($rules['sizes']);
        }
        if (!$this->item_additional_fields['style']['required']) {
            unset($rules['style']);
        }
        if (!$this->item_additional_fields['group']['required']) {
            unset($rules['group_id']);
        }
        if (!$this->item_additional_fields['brand']['required']) {
            unset($rules['brand']);
        }
        if (!$this->item_additional_fields['batch']['required']) {
            unset($rules['expire_day']);
        }
        if (!$this->item_additional_fields['code']['required']) {
            unset($rules['code']);
        }
        if (!$this->item_additional_fields['barcode']['required']) {
            unset($rules['barcode']);
        }
        if (!$this->item_additional_fields['qrcode']['required']) {
            unset($rules['qrcode']);
        }

        if (!$this->item_additional_fields['feature']['required']) {
            unset($rules['feature']);
        }


        if (!$this->item_additional_fields['delivery_time']['required']) {
            unset($rules['delivery_time']);
        }
        if (!$this->settings->item_warranty) {
            unset($rules['warranty_day']);
        }
        elseif(!isset($_REQUEST['warranty_switch'])){
            unset($rules['warranty_day']);
        }


        if (!$this->manufacture) {
            unset($rules['inventory_types']);
        }


        $validation = $validation_instance->validate($rules,array(
            "inventory_types.*" => "Please save the inventory type new tag and try again",
            "sizes.*" => "Please save the size new tag and try again",
        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }


        return $debugger_instance;
    }

    public function is_code_exist(){
        if (!$this->code){
            return false;
        }
        $sql = " where code = :code and active != :active ";

        $sql_data = array(
            ":code" => $this->code,
            ":active" => 2,
        );

        /// editable is true code will be with not self item id
        if ($this->item_id){
            $sql .= " and item_id != :item_id";
            $sql_data[":item_id"] = $this->item_id;
        }
        return $this->assistant->crud->retriever("items","id",$sql,$sql_data,false);

    }
    public function is_qrcode_exist(){
        if (!$this->code){
            return false;
        }
        $sql = " where qrcode = :code and active != :active ";

        $sql_data = array(
            ":code" => $this->code,
            ":active" => 2,
        );

        /// editable is true code will be with not self item id
        if ($this->item_id){
            $sql .= " and item_id != :item_id";
            $sql_data[":item_id"] = $this->item_id;
        }
        return $this->assistant->crud->retriever("items","id",$sql,$sql_data,false);

    }

    public function is_style_exist(){
        if (!$this->style){
            return false;
        }
        $sql = " where style = :style and active != :active ";

        $sql_data = array(
            ":style" => $this->style,
            ":active" => 2,
        );

        /// editable is true code will be with not self item id
        if ($this->item_id){
            $sql .= " and item_id != :item_id";
            $sql_data[":item_id"] = $this->item_id;
        }
        return $this->assistant->crud->retriever("items","id",$sql,$sql_data,false);

    }

    public function is_model_number_exist(){
        if (!$this->model_number){
            return false;
        }
        $sql = " where model_number = :model_number and active != :active ";

        $sql_data = array(
            ":model_number" => $this->model_number,
            ":active" => 2,
        );

        /// editable is true model_number will be with not self item id
        if ($this->item_id){
            $sql .= " and item_id != :item_id";
            $sql_data[":item_id"] = $this->item_id;
        }

        return $this->assistant->crud->retriever("items","id",$sql,$sql_data,false);

    }

    public function is_barcode_exist(){
        if (!$this->barcode){
            return false;
        }
        $sql = " where barcode = :barcode and active != :active ";

        $sql_data = array(
            ":barcode" => $this->barcode,
            ":active" => 2,
        );

        /// editable is true barcode will be with not self item id
        if ($this->item_id){
            $sql .= " and item_id != :item_id";
            $sql_data[":item_id"] = $this->item_id;
        }

        return $this->assistant->crud->retriever("items","id",$sql,$sql_data,false);

    }
    

    public function form_data_collection(){

        $this->active = 0;
        $this->service = 0;
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->warranty_switch = 0;
        $this->warranty_switch = $_REQUEST['warranty_switch'] ?? $this->warranty_switch;

        $this->promotion_start_time = $_REQUEST['promotion_start_time'] ?? $this->promotion_start_time;
        $this->promotion_end_time = $_REQUEST['promotion_end_time'] ?? $this->promotion_end_time;
        $this->promotion_status = 0;
        $this->promotion_status = $_REQUEST['promotion_status'] ?? $this->promotion_status;
        $this->promotion_category = $_REQUEST['promotion_category'] ?? $this->promotion_category;
        $this->name = $_REQUEST['item_name'] ?? $this->name;
        $this->category_id = $_REQUEST['category_id'] ?? $this->category_id;
        $this->country_of_origin = $_REQUEST['country_of_origin'] ?? $this->country_of_origin;
        $this->rack_ids = $_REQUEST['rack_id'] ?? $this->rack_ids;
        $this->parts_number = $_REQUEST['parts_number'] ?? $this->parts_number;
        $this->size_ids = $_REQUEST['sizes'] ?? $this->size_ids;
        $this->inventory_type_ids = $_REQUEST['inventory_types'] ?? $this->inventory_type_ids;
        $this->group_id = $_REQUEST['group_id'] ?? $this->group_id;
        $this->brand_id = $_REQUEST['brand'] ?? $this->brand_id;
        $this->model_number = $_REQUEST['model_number'] ?? $this->model_number;
        $this->bag_size = $_REQUEST['bag_size'] ?? $this->bag_size;
        $this->style = $_REQUEST['style'] ?? $this->style;
        $this->bangla_item_name = $_REQUEST['bangla_item_name'] ?? $this->bangla_item_name;
        $this->vat_amount = $_REQUEST['vat'] ?? $this->vat_amount;
        $this->vat_type = $_REQUEST['vat_type'] ?? $this->vat_type;
        $this->selling_price = $_REQUEST['selling_price'] ?? $this->selling_price;
        $this->purchase_price = $_REQUEST['purchase_price'] ?? $this->purchase_price;
        $this->offer_price = $_REQUEST['offer_price'] ?? $this->offer_price;
        $this->unit_name = $_REQUEST['item_unit'] ?? $this->unit_name;
        $this->code = $_REQUEST['code'] ?? $this->code;
        $this->barcode = $_REQUEST['barcode'] ?? $this->barcode;
        $this->expire_day = $_REQUEST['expire_day'] ?? $this->expire_day;
        $this->weight_per_unit = $_REQUEST['weight_per_unit'] ?? $this->weight_per_unit;
        $this->short_description = $_REQUEST['short_description'] ?? $this->short_description;
        $this->description = $_REQUEST['description'] ?? $this->description;
        $this->video = $_REQUEST['video'] ?? $this->video;
        $this->delivery_time = $_REQUEST['delivery_time'] ?? $this->delivery_time;
        $this->warranty_day = $_REQUEST['warranty_day'] ?? $this->warranty_day;
        $this->qrcode = $_REQUEST['qrcode'] ?? $this->qrcode;
        $this->seo_tags = $_REQUEST['seo_tags'] ?? $this->seo_tags;
        $this->feature = $_REQUEST['feature'] ?? $this->feature;




        $this->service = $_REQUEST['service'] ?? $this->service;

        if (!$this->item_id){
            if (!$this->barcode and $this->code){
                $this->barcode = $this->code;
            }
            elseif (!$this->barcode and !$this->code){
                $this->barcode = $this->generate_barcode();
            }

            if (!$this->qrcode and $this->code){
                $this->qrcode = $this->code;
            }
            elseif (!$this->qrcode and !$this->code){
                $this->qrcode = $this->generate_barcode();
            }



        }

        $this->notification_switch = 0;
        $this->notification_switch = $_REQUEST['notification_switch'] ?? $this->notification_switch;
        $this->notification_amount = $_REQUEST['notification_amount'] ?? $this->notification_amount;

        $this->assignable_branches = $_REQUEST['permission_branches'] ?? $this->assignable_branches;

        if ($this->assignable_branches){
            if ($this->assignable_branches[0] == 'all'){
                $branch_instance = new Branch($this->assistant->crud->connection);
                $branches = $branch_instance->all_type_branches()->data;
                $this->assignable_branches = array();
                foreach ($branches as $branch){
                    $this->assignable_branches[] = $branch['branch_id'];
                }
            }

        }

        $this->time = $this->assistant->time->current_time_stamp();

        return true;
    }

    public function generate_barcode(){
        $barcode = "";
        $string_instance = new StringAction();
        while (true){
            $barcode = $string_instance->generateRandomString();
            $sql = " where barcode = :barcode and active != :active ";
            $sql_data = array(
                ":barcode" => $barcode,
                ":active" => 2,
            );
            $query_result = $this->assistant->crud->retriever("items","id",$sql,$sql_data,false);

            if (!$query_result){
                break;
            }
        }

        return $barcode;
    }
    public function save_image(){
        $debugger = new Debugger();
        $file_instance = new FileAction();

        $default_image_switch = 1;
        if ($this->item_id){
            $default_image_switch = 0;
        }

        //upload logo image
        $upload_image = $file_instance->image_uploader("image","item image",$default_image_switch ? 'item' : '');
        if ($upload_image->status){
            $upload_data = $upload_image->data;
            $this->image = $upload_data['file_path'];
        }
        else{
            $debugger->merge_issues_from_other($upload_image);
        }


        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;
    }

    public function delete($item_id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($item_id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("items","where item_id = :item_id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":item_id" => $item_id
                    )
                ));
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

    public function update_item($item_id,$update){
        $this->assistant->crud->modifier("items","where item_id = :item_id",array(
            "updates" => $update,
            "condition_data" => array(
                ":item_id" => $item_id
            )
        ));
    }

    public function add_rack($item_id,$rack){
        $debugger = new Debugger();
        try{

            new MysqlTransaction(function ($transaction) use($item_id,$rack,&$debugger){
                $this->assistant->crud->connection = $transaction->connection;

                $tag_id = 0;
                $add_tag = (new Tag($this->assistant->crud->connection))->add_multiple($rack,"item_rack");
                if ($add_tag->status){
                    $tag_id = $add_tag->data[0]['id'];
                }

                $rack_instance = new Rack($this->assistant->crud->connection);
                $rack_instance->update_properties_by_rack($tag_id,$item_id);
                if ($rack_instance->assigned){
                    $debugger->status = 1;
                    $debugger->data = (new Rack($this->assistant->crud->connection))->get_racks($item_id);
                    return $debugger;
                }
                else{
                    $rack_instance->rack_id = $tag_id;
                    $rack_instance->item_id = $item_id;
                    $rack_instance->time = $this->assistant->time->current_time_stamp();
                    $rack_instance->active = 1;
                    $rack_instance->create();
                    $debugger->data = (new Rack($this->assistant->crud->connection))->get_racks($item_id);
                    $debugger->status = 1;

                }
                $transaction->status = 1;


            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);



        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->add_message("Rack add successful");
        }
        return $debugger;
    }
    public function delete_rack($item_id,$rack){
        $debugger = new Debugger();
        try{
            $tag_instance = new Tag($this->assistant->crud->connection);
            $tag_instance->update_properties_by_tag($rack,"item_rack");

            $rack_instance = new Rack($this->assistant->crud->connection);
            $rack_instance->update_properties_by_rack($tag_instance->id,$item_id);

            $rack_instance->delete_rack($rack_instance->id);
            $debugger->status = 1;
            $debugger->data = (new Rack($this->assistant->crud->connection))->get_racks($item_id);
            $debugger->add_message("Rack delete successful");

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }


}