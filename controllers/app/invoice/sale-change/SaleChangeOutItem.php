<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/19/2021
 * Time: 12:07 PM
 */

class SaleChangeOutItem
{
    public $model;
    public $assistant;

    use \App\SaleChangeOutItem\Model\SaleChangeOutItemTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\SaleChangeOutItem\Model\SaleChangeOutItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        $this->assistant->crud->creator("invoice_delivery_change_out_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }

    public function get_change_out_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\SaleChangeOutItem\Model\SaleChangeOutItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = invoice_delivery_change_out_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = invoice_delivery_change_out_items.unit_id  
        left join documents as challan_document on challan_document.document_id = invoice_delivery_change_out_items.challan_id 
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = invoice_delivery_change_out_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = invoice_delivery_change_out_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        left join item_batches on item_batches.id = invoice_delivery_change_out_items.batch 
        left join item_warranty_serials on item_warranty_serials.id = invoice_delivery_change_out_items.warranty_serial 
        where invoice_delivery_change_out_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("invoice_delivery_change_out_items",$columns,$sql,$data,true);
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();

        $document_item_row_ids = array();
        foreach ($result as $item){
            $item_ids[] = $item['item_id'];
            $document_item_row_ids[] = $item['id'];
        }

        $items_serials = array();
        if ($setting_instance->item_warranty){
            $items_serials = (new SaleChangeOutItemWarrantySerial($this->assistant->crud->connection))->get_multiple_invoice_delivery_change_out_item_warranty_serials($document_item_row_ids);


        }

        $array_instance = new ArrayAction();
        foreach ($result as $index => $item){
            $change_out_document_item = new \App\SaleChangeOutItem\Model\SaleChangeOutItemDocumentView();
            foreach ($item as $key => $value){
                $change_out_document_item->$key = $value;
            }
            $change_out_document_item->line_total = $this->assistant->number->amount($change_out_document_item->line_total,2);
            $change_out_document_item->rate = $this->assistant->number->amount($change_out_document_item->rate,2);
            $change_out_document_item->quantity = $this->assistant->number->amount($change_out_document_item->quantity);
            $sale_change_in_item_custom_view = new \App\SaleChangeInItem\Model\SaleChangeInItemPropertyView();
            if ($setting_instance->item_warranty and $item['warranty_switch']) {
                ///// serials name generate
                $serial_names = array();
                $filter_serials = $array_instance->query_in_array($items_serials,array("document_item_row_id" => $item['id']),true);
                foreach ($filter_serials as $serial_item){
                    $serial_names[] = $serial_item['warranty_serial_name'];

                }

                $sale_change_in_item_custom_view->warranty_serial_name = join(", ",$serial_names);
            }
            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\SaleChangeOutItem\Model\SaleChangeOutItemDocumentView(),$change_out_document_item),get_object_vars($sale_change_in_item_custom_view));

        }

        return $result;

    }
    public function get_sale_change_out_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\SaleChangeOutItem\Model\SaleChangeOutItemSaleDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = invoice_delivery_change_out_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = invoice_delivery_change_out_items.unit_id  
        left join documents as challan_document on challan_document.document_id = invoice_delivery_change_out_items.challan_id 
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = invoice_delivery_change_out_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = invoice_delivery_change_out_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        left join item_batches on item_batches.id = invoice_delivery_change_out_items.batch 
        left join item_warranty_serials on item_warranty_serials.id = invoice_delivery_change_out_items.warranty_serial
        
        left join invoice_delivery_challans on invoice_delivery_challans.document_id = invoice_delivery_change_out_items.challan_id 
        left join invoice_sales on invoice_delivery_challans.document_id_of = invoice_sales.document_id  
        
        left join documents on documents.document_id = invoice_delivery_change_out_items.document_id 
        where invoice_sales.document_id = :document_id and documents.active != :delete";
        $data = array(
            ":document_id" => $document_id,
            ":delete" => 2,
        );
        $result = $this->assistant->crud->retriever("invoice_delivery_change_out_items",$columns,$sql,$data,true);
        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();

        $document_item_row_ids = array();
        foreach ($result as $item){
            $item_ids[] = $item['item_id'];
            $document_item_row_ids[] = $item['id'];
        }

        $items_serials = array();
        if ($setting_instance->item_warranty){
            $items_serials = (new SaleChangeOutItemWarrantySerial($this->assistant->crud->connection))->get_multiple_invoice_delivery_change_out_item_warranty_serials($document_item_row_ids);


        }

        $array_instance = new ArrayAction();
        foreach ($result as $index => $item){
            $change_out_document_item = new \App\SaleChangeOutItem\Model\SaleChangeOutItemSaleDocumentView();
            foreach ($item as $key => $value){
                $change_out_document_item->$key = $value;
            }
            $change_out_document_item->time = $this->assistant->time->text_date_time(TIME_FORMAT,$change_out_document_item->time);
            $change_out_document_item->line_total = $this->assistant->number->amount($change_out_document_item->line_total,2);
            $change_out_document_item->rate = $this->assistant->number->amount($change_out_document_item->rate,2);
            $change_out_document_item->quantity = $this->assistant->number->amount($change_out_document_item->quantity);
            $sale_change_in_item_custom_view = new \App\SaleChangeInItem\Model\SaleChangeInItemPropertyView();
            if ($setting_instance->item_warranty and $item['warranty_switch']) {
                ///// serials name generate
                $serial_names = array();
                $filter_serials = $array_instance->query_in_array($items_serials,array("document_item_row_id" => $item['id']),true);
                foreach ($filter_serials as $serial_item){
                    $serial_names[] = $serial_item['warranty_serial_name'];

                }

                $sale_change_in_item_custom_view->warranty_serial_name = join(", ",$serial_names);
            }
            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\SaleChangeOutItem\Model\SaleChangeOutItemSaleDocumentView(),$change_out_document_item),get_object_vars($sale_change_in_item_custom_view));

        }

        return $result;

    }

    public function get_change_out_report_data($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $start_date = $requirement['start_date'] ?? '';
        $end_date = $requirement['end_date'] ?? '';
        $receiver_id = $requirement['receiver_id'] ?? '';
        $sale_person_id = $requirement['sale_person_id'] ?? '';
        $branch_id = $requirement['branch_id'] ?? '';
        $document_ids = $requirement['document_ids'] ?? array();


        $columns = $this->assistant->crud->columns_by_model(new \App\SaleChangeOutItem\Model\SaleChangeOutReportView());
        $sql = " left join documents on documents.document_id = invoice_delivery_change_out_items.document_id 
        left join invoice_delivery_challans on invoice_delivery_challans.document_id = invoice_delivery_change_out_items.challan_id 
        left join invoice_sales on invoice_sales.document_id = invoice_delivery_challans.document_id_of  
        left join branch_items on branch_items.branch_item_id = invoice_delivery_change_out_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join item_units on item_units.id = items.default_unit_id 
     
        
        where  documents.active != :delete ";
        $data = array(
            ":delete" => 2,
        );


        $join_document_ids = $this->assistant->crud->sql_in_maker($document_ids);
        $sql .= " and invoice_sales.document_id in ($join_document_ids) ";

//        if ($start_date){
//            $sql .= " and DATE(documents.time)>=:start_date ";
//            $data[':start_date'] = $start_date;
//
//        }
//
//        if ($end_date){
//            $sql .= " and DATE(documents.time)<=:end_date ";
//            $data[':end_date'] = $end_date;
//
//        }
//
//        if ($receiver_id){
//            $sql .= " and documents.receiver_id = :user_id ";
//            $data[':user_id'] = $receiver_id;
//
//        }
//        if ($sale_person_id){
//            $sql .= " and user_sales_records.user_id = :sale_person_id ";
//            $data[':sale_person_id'] = $sale_person_id;
//
//        }
//
//        if ($branch_id){
//            $sql .= " and documents.branch_id = :branch_id ";
//            $data[':branch_id'] = $branch_id;
//
//        }

        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("invoice_delivery_change_out_items",$columns,$sql,$data,true);
        $document_type_option = (new Document($this->assistant->crud->connection))->document_type_option_info(1,4);

        $change_out_total = 0;
        $cogs_total = 0;
        $gross_profit_total = 0;

        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
            $debugger->data[$index]['line_total'] = $this->assistant->number->amount($item['line_total'],2);
            $debugger->data[$index]['flat_quantity'] = $this->assistant->number->amount($item['flat_quantity'],2);
            $debugger->data[$index]['cogs'] = $this->assistant->number->amount($item['cogs'],2);
            $debugger->data[$index]['document_type'] = $document_type_option->type_label;
            $debugger->data[$index]['document_type_option'] = $document_type_option->type_option_label;
            $debugger->data[$index]['gross_profit'] = $item['line_total'] - $item['cogs'];

            $change_out_total += $item['line_total'];
            $cogs_total += $item['cogs'];
            $gross_profit_total += $debugger->data[$index]['gross_profit'];
        }

        $debugger->add_property('change_out_total',$change_out_total);
        $debugger->add_property('cogs_total',$cogs_total);
        $debugger->add_property('gross_profit_total',$gross_profit_total);


        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", 0 ? 0 : 1);
        return $debugger;

    }
}