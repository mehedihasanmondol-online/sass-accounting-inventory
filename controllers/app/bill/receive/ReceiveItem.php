<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/12/2021
 * Time: 2:04 PM
 */

class ReceiveItem
{
    public $model;
    public $assistant;

    use \App\ReceiveItem\Model\ReceiveItemTrait;

    public $table_name = "bill_receive_items";

    public function __construct($connection = null)
    {
        $this->model = new App\ReceiveItem\Model\ReceiveItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("bill_receive_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_receive_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\ReceiveItem\Model\ReceiveItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = bill_receive_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = bill_receive_items.unit_id  
        left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id 
        
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = bill_receive_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = bill_receive_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        left join item_batches on item_batches.id = bill_receive_items.batch 
        left join documents on documents.document_id = bill_receive_items.document_id 
        where bill_receive_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("bill_receive_items",$columns,$sql,$data,true);

        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();

        $item_ids = array();
        $document_item_row_ids = array();
        foreach ($result as $item){
            $item_ids[] = $item['item_id'];
            $document_item_row_ids[] = $item['id'];
        }

        $items_serials = array();
        if ($setting_instance->item_warranty){
            $items_serials = (new ReceiveItemWarrantySerial($this->assistant->crud->connection))->get_multiple_bill_receive_item_warranty_serials($document_item_row_ids);
        }
        $array_instance = new ArrayAction();

        foreach ($result as $index => $item){
            $receive_document_item = new \App\ReceiveItem\Model\ReceiveItemDocumentView();
            foreach ($item as $key => $value){
                $receive_document_item->$key = $value;
            }
            $receive_document_item->flat_quantity = $this->assistant->number->amount($receive_document_item->flat_quantity);
            $receive_document_item->quantity = $this->assistant->number->amount($receive_document_item->quantity);
            $receive_document_item->delivered_quantity = $this->assistant->number->amount($receive_document_item->delivered_quantity);
            $receive_document_item->storage_rate = $this->assistant->number->amount($receive_document_item->storage_rate,2);

            $receive_document_item->rate = $this->assistant->number->amount($receive_document_item->rate,2);
            $receive_document_item->line_total = $this->assistant->number->amount($receive_document_item->line_total,2);
            $receive_document_item->grand_line_total = $this->assistant->number->amount($receive_document_item->grand_line_total,2);

            $receive_item_custom_view = new \App\ReceiveItem\Model\ReceiveItemPropertyView();
            if ($setting_instance->item_warranty and $item['warranty_switch']) {
                ///// serials name generate
                $warranty_serials = array();
                $serial_names = array();
                $filter_serials = $array_instance->query_in_array($items_serials,array("document_item_row_id" => $item['id']),true);
                foreach ($filter_serials as $serial_item){
                    $warranty_serials[] = $serial_item['warranty_serial'];
                    $serial_names[] = $serial_item['warranty_serial_name'];

                }

                $receive_item_custom_view->warranty_serial_name = join(", ",$serial_names);
                $receive_item_custom_view->serial_field = 1;
                $receive_item_custom_view->transfer_serial_ids = $warranty_serials;
            }

            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\ReceiveItem\Model\ReceiveItemDocumentView(),$receive_document_item),get_object_vars($receive_item_custom_view));

        }
        return $result;

    }

    function cold_storage_month_difference($start_date,$end_date)
    {

        $start_date = $start_date.' 00:00:00';
        $end_date = $end_date." 00:00:00";
        /// month difference always -1 day from ending date
        $end_date =(new Time())->next_time(-1,0,0,"Y-m-d",$end_date).' 00:00:00';
        $start = new DateTime($start_date);
        $end = new DateTime($end_date);
        $diff = $end->diff($start,true);

        $yearsInMonths = $diff->format('%r%y') * 12;
        $months = $diff->format('%r%m');
        $totalMonths = $yearsInMonths + $months;

        /// if 1 day change then difference will be 1 month
        return $totalMonths + 1; //
    }

    public function get_cold_storage_report_data($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $start_date = $requirement['start_date'] ?? '';
        $end_date = $requirement['end_date'] ?? '';
        $branch_id = $requirement['branch_id'] ?? '';
        $item_id = $requirement['item_id'] ?? '';
        $date_type = $requirement['date_type'] ?? '';
        $group_id = $requirement['group_id'] ?? '';
        $category_id = $requirement['category_id'] ?? '';
        $size_id = $requirement['size_id'] ?? '';
        $inventory_type_id = $requirement['inventory_type_id'] ?? '';
        $brand_id = $requirement['brand_id'] ?? '';

        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_property();
        $settings->update_property();
        $settings->update_item_additional_fields_property();
        $settings->update_required_document_property();
        $settings->set_manufacture_item_additional_field();

        $join_sql = "";


        if ($settings->item_additional_fields['size']){
            $join_sql .= " left join branch_item_sizes on branch_item_sizes.branch_item_size_id = bill_receive_items.branch_item_size_id 
            left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
            left join tags as size_tag on size_tag.id = item_sizes.size_id ";
        }
        if ($settings->is_manufacture_switch_on()){
            $join_sql .= " left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = bill_receive_items.branch_item_inventory_type_id 
            left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
            left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id ";
        }


        $columns = $this->assistant->crud->columns_by_model(new \App\ReceiveItem\Model\ReceiveItemReportView());

        $sql = "left join documents on documents.document_id = bill_receive_items.document_id 
        left join bill_receives on bill_receives.document_id = bill_receive_items.document_id 
        left join branch_items on branch_items.branch_item_id = bill_receive_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join item_units on item_units.id = bill_receive_items.unit_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id  
        left join tags as group_tag on group_tag.id = items.group_id 
        left join tags as category_tag on category_tag.id = items.category_id 
        
        
        $join_sql
        left join document_base_stocks on 
        document_base_stocks.branch_item_id = bill_receive_items.branch_item_id  
         and 
         bill_receive_items.batch = document_base_stocks.batch 
        where  documents.active != :delete and bill_receives.receive_date != :blank_date and document_base_stocks.stock > :zero ";
        $data = array(
            ":delete" => 2,
            ":zero" => 0,
            ":blank_date" => "0000-00-00",
        );

        if ($date_type == 'issue_date'){
            if ($start_date){
                $sql .= " and DATE(bill_receives.issue_date)>=:start_date ";
                $data[':start_date'] = $start_date;

            }

            if ($end_date){
                $sql .= " and DATE(bill_receives.issue_date)<=:end_date ";
                $data[':end_date'] = $end_date;

            }
        }
        else{
            if ($start_date){
                $sql .= " and DATE(documents.time)>=:start_date ";
                $data[':start_date'] = $start_date;

            }

            if ($end_date){
                $sql .= " and DATE(documents.time)<=:end_date ";
                $data[':end_date'] = $end_date;

            }
        }

        if ($item_id){
            $sql .= " and items.item_id = :item_id ";
            $data[':item_id'] = $item_id;

        }


        if ($branch_id){
            $sql .= " and documents.branch_id = :branch_id ";
            $data[':branch_id'] = $branch_id;

        }

        if ($group_id){
            $sql .= " and items.group_id = :group_id ";
            $data[':group_id'] = $group_id;

        }

        if ($brand_id){
            $sql .= " and items.brand_id = :brand_id ";
            $data[':brand_id'] = $brand_id;

        }

        if ($category_id){
            $sql .= " and items.category_id = :category_id ";
            $data[':category_id'] = $category_id;

        }

        if ($size_id){
            $sql .= " and item_sizes.size_id = :size_id ";
            $data[':size_id'] = $size_id;

        }

        if ($inventory_type_id){
            $sql .= " and item_inventory_types.inventory_type_id like :inventory_type_id ";
            $data[':inventory_type_id'] = "%".$inventory_type_id."%";

        }

        $sql .= " group by bill_receive_items.id ";

        if ($limit){
            $sql .= " limit $skip,$limit ";

        }

        $debugger->data = $this->assistant->crud->retriever("bill_receive_items",$columns,$sql,$data,true);

        $invoice_total = 0;
        $current_date = date("Y-m-d");
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['mark'] = 0;
            $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['issue_date']);
            $debugger->data[$index]['storage_rate'] = $this->assistant->number->amount($item['storage_rate'],2);
            $debugger->data[$index]['quantity'] = $this->assistant->number->amount($item['delivered_quantity']);
            $debugger->data[$index]['storage_month'] = $this->cold_storage_month_difference($this->assistant->time->text_date_time("Y-m-d",$item['issue_date']),$current_date);

            $debugger->data[$index]['line_total'] = $this->assistant->number->amount($item['storage_rate'] * $item['delivered_quantity'],2);
            $debugger->data[$index]['grand_line_total'] = $this->assistant->number->amount($debugger->data[$index]['line_total'] * $debugger->data[$index]['storage_month'],2);

            $invoice_total += $debugger->data[$index]['grand_line_total'];

        }

        $debugger->add_property('bill_total',$invoice_total);


        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", 0 ? 0 : 1);
        return $debugger;

    }

    public function update_delivered_quantity($quantity,$document_id,$branch_item_id,$branch_item_size_id,$branch_item_inventory_type_id,$batch,$warranty_serial,$row_id){

        return $this->assistant->crud->modifier("bill_receive_items","where 
        document_id = :document_id 
         and branch_item_id = :branch_item_id 
         and branch_item_size_id = :branch_item_size_id 
         and branch_item_inventory_type_id = :branch_item_inventory_type_id 
         and batch = :batch 
         and warranty_serial = :warranty_serial 
         and id = :id 
         ",array(
             "updates" => array(
                 "delivered_quantity" => $quantity
             ),
            "condition_data" => array(
                ":document_id" => $document_id,
                ":branch_item_id" => $branch_item_id,
                ":branch_item_size_id" => $branch_item_size_id,
                ":branch_item_inventory_type_id" => $branch_item_inventory_type_id,
                ":batch" => $batch,
                ":warranty_serial" => $warranty_serial,
                ":id" => $row_id,
            )

        ));
    }

    public function update_storage_rate($storage_rate,$document_id,$branch_item_id,$branch_item_size_id,$branch_item_inventory_type_id,$batch,$warranty_serial){

        return $this->assistant->crud->modifier("bill_receive_items","where 
        document_id = :document_id 
         and transfer_branch_item_id = :branch_item_id 
         and transfer_branch_item_size_id = :branch_item_size_id 
         and transfer_branch_item_inventory_type_id = :branch_item_inventory_type_id 
         and transfer_batch = :batch 
         and transfer_warranty_serial = :warranty_serial 
         ",array(
            "updates" => array(
                "storage_rate" => $storage_rate
            ),
            "condition_data" => array(
                ":document_id" => $document_id,
                ":branch_item_id" => $branch_item_id,
                ":branch_item_size_id" => $branch_item_size_id,
                ":branch_item_inventory_type_id" => $branch_item_inventory_type_id,
                ":batch" => $batch,
                ":warranty_serial" => $warranty_serial,
            )

        ));
    }

}