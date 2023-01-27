<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/9/2021
 * Time: 9:23 AM
 */

class BranchItemIncrement
{
    public $model;
    public $assistant;

    use \App\BranchItemIncrement\Model\BranchItemIncrementTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\BranchItemIncrement\Model\BranchItemIncrement();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        $this->assistant->crud->creator("branch_item_increments",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }


    public function get_increments($requirements=array(),$limit,$skip){

        $sql = " limit $skip,$limit";
        $columns = $this->assistant->crud->columns_by_model(new \App\BranchItemIncrement\Model\BranchItemIncrementMigrationView());
        return $this->assistant->crud->retriever("branch_item_increments", $columns, $sql, array(

        ), true);
    }

    public function get_first_entry_date(){
        $sql = " order by time asc 
         limit 1";
        $result = $this->assistant->crud->retriever("branch_item_increments","date(time) as date",$sql,array(

        ));
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_last_entry_date(){
        $sql = "
         order by time desc limit 1";
        $result = $this->assistant->crud->retriever("branch_item_increments","date(time) as date",$sql,array(

        ));
        return $result['date'] ?? date("Y-m-d");
    }

    public function get_multiple_increment_item_warranty_serials($document_item_row_ids){
        $columns = $this->assistant->crud->columns_by_model(new \App\BranchItemIncrementWarrantySerial\Model\BranchItemIncrementWarrantySerialDocumentView());
        $join_ids = $this->assistant->crud->sql_in_maker($document_item_row_ids);
        $sql = "left join item_warranty_serials on  item_warranty_serials.id = branch_item_increment_warranty_serials.warranty_serial 
        where branch_item_increment_warranty_serials.document_item_row_id in($join_ids) ";
        $data = array(
        );

        return $this->assistant->crud->retriever("branch_item_increment_warranty_serials",$columns,$sql,$data,true);
    }

    public function get_report_data($requirement=array(),$limit=0,$skip=0){
        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_property();
        $settings->update_required_document_property();
        $settings->update_item_additional_fields_property();
        $settings->set_manufacture_item_additional_field();
        $manufacture_switch = $settings->is_manufacture_switch_on();

        $debugger = new Debugger();
        $array_instance = new ArrayAction();

        $start_date = $requirement['start_date'] ?? '';
        $end_date = $requirement['end_date'] ?? '';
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
        if (gettype($item_ids) != 'array'){
            $item_ids = explode(",",$item_ids);
        }

        $item_ids = $array_instance->remove_empty_elements($item_ids);
        $columns = $this->assistant->crud->columns_by_model(new App\BranchItemIncrement\Model\ItemStockValueView());

        $join_sql = "";

        $size_join_sql = "
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = branch_item_increments.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
            
        ";

        $inventory_type_join_sql = "
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = branch_item_increments.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
       
            
        ";

        $combined_stock_join_sql = "
        left join combined_additional_stocks on 
        combined_additional_stocks.combined_stock_id = branch_item_increments.combined_stock_id 
       
        ";





        if ($settings->item_additional_fields['size']['active']){
            $join_sql .= $size_join_sql;
            $columns = $this->assistant->crud->columns_by_model(new App\BranchItemIncrement\Model\ItemSizeStockValueView());
        }

        if ($manufacture_switch){
            $join_sql .= $inventory_type_join_sql;
            $columns = $this->assistant->crud->columns_by_model(new App\BranchItemIncrement\Model\ItemInventoryTypeStockValueView());

        }

        if ($settings->item_additional_fields['size']['active'] and $manufacture_switch){
            $join_sql .= $combined_stock_join_sql;
            $columns = $this->assistant->crud->columns_by_model(new App\BranchItemIncrement\Model\ItemSizeAndInventoryTypeStockValueView());

        }


        $sql = "
        
         left join branch_items on branch_items.branch_item_id = branch_item_increments.branch_item_id 
         left join items on items.item_id = branch_items.item_id 
         
        
        $join_sql
        
        left join item_units as default_unit_info on default_unit_info.id = branch_item_increments.unit_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id  
        left join tags as group_tag on group_tag.id = items.group_id 
        left join tags as category_tag on category_tag.id = items.category_id 
        
        left join item_batches on item_batches.id = branch_item_increments.batch 
        
        left join documents on documents.document_id = branch_item_increments.document_id 
        left join profiles on profiles.user_id = documents.creator_id 
        
         where branch_items.active = :assign_active 
        ";


        $sql_data = array(
            ":assign_active" => 1,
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

        if ($settings->item_additional_fields['size']['active']){
            $sql .= " and item_sizes.active = :size_active";
            $sql_data[':size_active'] = 1;
        }

        if ($manufacture_switch){
            $sql .= " and item_inventory_types.active = :inventory_type_active";
            $sql_data[':inventory_type_active'] = 1;

        }

        if ($start_date){
            $sql .= " and DATE(branch_item_increments.time)>=:start_date ";
            $sql_data[':start_date'] = $start_date;

        }

        if ($end_date){
            $sql .= " and DATE(branch_item_increments.time)<=:end_date ";
            $sql_data[':end_date'] = $end_date;

        }

        $sql .= "  group by branch_item_increments.id  ";
        if ($limit){
            $sql .= " limit $skip,$limit ";
        }

        $debugger->data = $this->assistant->crud->retriever("branch_item_increments",$columns,$sql,$sql_data,true);

        $item_ids = array();
        $document_item_row_ids = array();
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['quantity'] = $this->assistant->number->amount($item['quantity']);
            $debugger->data[$index]['rate'] = $this->assistant->number->amount($item['rate']);
            $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);

            $item_ids[] = $item['item_id'];
            $document_item_row_ids[] = $item['id'];
        }
        if ($settings->item_additional_fields['parts_number']['active']) {
            $part_numbers = (new PartNumber($this->assistant->crud->connection))->get_multiple_item_part_numbers($item_ids);
            foreach ($debugger->data as $index => $item) {

                $part_number_names = array();
                $filter = $array_instance->query_in_array($part_numbers, array(
                    "item_id" => $item['item_id']
                ), true);
                foreach ($filter as $part_number) {
                    $part_number_names[] = $part_number['part_number'];
                }
                if (!$part_number_names) {
                    $part_number_names[] = "";
                }
                $part_number = join(", ", $part_number_names);
                $debugger->data[$index]['parts_number'] = $part_number;

            }
        }
        if ($settings->item_warranty) {
            $items_serials = (new BranchItemIncrementWarrantySerial($this->assistant->crud->connection))->get_multiple_branch_item_increment_warranty_serials($document_item_row_ids);
            foreach ($debugger->data as $index => $item) {

                $serial_names = array();
                $filter_serials = $array_instance->query_in_array($items_serials,array("document_item_row_id" => $item['id']),true);
                foreach ($filter_serials as $serial_item){
                    $serial_names[] = $serial_item['warranty_serial_name'];

                }

                $debugger->data[$index]['warranty_serial_name'] = join(", ",$serial_names);

            }
        }



        $debugger->status = 1;
        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $item_ids ? 0 : 1);

        return $debugger;
    }

}