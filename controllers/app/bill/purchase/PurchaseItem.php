<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/11/2021
 * Time: 4:18 PM
 */

class PurchaseItem
{
    public $model;
    public $assistant;

    use \App\PurchaseItem\Model\PurchaseItemTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\PurchaseItem\Model\PurchaseItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("bill_purchase_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_copy_purchase_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\purchaseItem\Model\purchaseItemCopyView());
        $sql = " 
        where bill_purchase_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        return $result = $this->assistant->crud->retriever("bill_purchase_items",$columns,$sql,$data,true);
    }

    public function get_purchase_items($document_id){

        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_item_additional_fields_property();
        $setting_instance->update_required_document_property();
        $setting_instance->set_manufacture_item_additional_field();
        $setting_instance->update_property();

        $unit_instance = new Unit($this->assistant->crud->connection);
        $array_instance = new ArrayAction();
        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseItem\Model\PurchaseItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = bill_purchase_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = bill_purchase_items.unit_id  
        left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id 
        left join documents on documents.document_id = bill_purchase_items.document_id 
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = bill_purchase_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = bill_purchase_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        left join lc_shipment_items on lc_shipment_items.id = bill_purchase_items.shipment_item_row_id 
        
       
        
        where bill_purchase_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("bill_purchase_items",$columns,$sql,$data,true);

        $item_ids = array();
        $document_item_row_ids = array();

        $batch = "";

        foreach ($result as $item){
            $item_ids[] = $item['item_id'];
            $document_item_row_ids[] = $item['id'];
            $batch = $item['batch'];
        }

        $items_units = $unit_instance->get_multiple_item_units($item_ids);

        $document_base_stocks = array();
        if ($setting_instance->item_additional_fields['batch']['active']){
            $document_base_stocks = (new DocumentBaseStock($this->assistant->crud->connection))->get_batch_wise_document_base_stocks($batch);

        }

        $items_serials = array();
        if ($setting_instance->item_warranty){
            $items_serials = (new PurchaseItemWarrantySerial($this->assistant->crud->connection))->get_multiple_bill_purchase_item_warranty_serials($document_item_row_ids);


        }
        $racks = array();
        if ($setting_instance->item_additional_fields['rack']['document_view']){
            $racks = (new Rack($this->assistant->crud->connection))->get_multiple_item_racks($item_ids);
        }




        foreach ($result as $index => $item){
            $purchase_document_item = new \App\PurchaseItem\Model\PurchaseItemDocumentView();
            foreach ($item as $key => $value){
                $purchase_document_item->$key = $value;
            }
            $purchase_document_item->return_quantity = $this->assistant->number->amount($purchase_document_item->return_quantity);
            $purchase_document_item->delivered_quantity = $this->assistant->number->amount($purchase_document_item->delivered_quantity);
            $purchase_document_item->canceled_quantity = $this->assistant->number->amount($purchase_document_item->canceled_quantity);
            $purchase_document_item->flat_quantity = $this->assistant->number->amount($purchase_document_item->flat_quantity);
            $purchase_document_item->quantity = $this->assistant->number->amount($purchase_document_item->quantity);

            $purchase_document_item->rate = $this->assistant->number->amount($purchase_document_item->rate,2);
            $purchase_document_item->line_total = $this->assistant->number->amount($purchase_document_item->line_total,2);
            $purchase_document_item->vat = $this->assistant->number->amount($purchase_document_item->vat,2);
            $purchase_document_item->flat_vat = $this->assistant->number->amount($purchase_document_item->flat_vat,2);
            $purchase_document_item->grand_line_total = $this->assistant->number->amount($purchase_document_item->grand_line_total,2);


            $purchase_document_item_custom_view = new \App\PurchaseItem\Model\PurchaseItemDocumentCustomPropertyView();
            $purchase_document_item_custom_view->returnable_quantity = $this->assistant->number->amount($purchase_document_item->delivered_quantity - $purchase_document_item->return_quantity);
            $purchase_document_item_custom_view->receivable_quantity = $this->assistant->number->amount($purchase_document_item->flat_quantity - ($purchase_document_item->delivered_quantity + $purchase_document_item->canceled_quantity));

            $purchase_document_item_custom_view->adjustable_quantity = $this->assistant->number->amount($purchase_document_item->flat_quantity - ( $purchase_document_item->delivered_quantity + $purchase_document_item->canceled_quantity ));
            if ($purchase_document_item_custom_view->adjustable_quantity <= 0 ){
                $purchase_document_item_custom_view->adjustable_quantity = 0;
            }


            if ($setting_instance->item_warranty and $item['warranty_switch']) {
                ///// serials name generate
                $serial_names = array();
                $net_document_base_stock = 0;

                $filter_serials = $array_instance->query_in_array($items_serials,array("document_item_row_id" => $item['id']),true);

                $warranty_serials = array();
                foreach ($filter_serials as $serial_item){
                    $warranty_serials[] = $serial_item['warranty_serial'];
                }

                $serial_document_base_stocks = (new DocumentBaseStock($this->assistant->crud->connection))->get_warranty_serial_wise_document_base_stocks($warranty_serials);

                foreach ($filter_serials as $serial_item){

                    $filter_document_base_stock = $array_instance->query_in_array($serial_document_base_stocks, array(
                        "warranty_serial" => $serial_item['warranty_serial'],
                    ));

                    if (!$serial_item['adjusted']){
                        $net_document_base_stock += $filter_document_base_stock['stock'] ?? 0;
                    }

                    $warranty_serials[] = $serial_item['warranty_serial'];
                    $serial_names[] = $serial_item['warranty_serial_name'];

                }

                $purchase_document_item_custom_view->warranty_serial_name = join(", ",$serial_names);
                $purchase_document_item_custom_view->serial_field = 1;
                $purchase_document_item_custom_view->serials = $filter_serials;
                $purchase_document_item_custom_view->returnable_quantity = $this->assistant->number->amount($net_document_base_stock);


            }

            if ($setting_instance->purchase_stock_reconciliation){
                $purchase_document_item_custom_view->returnable_quantity = 0;
            }
            else{
                if ($setting_instance->item_additional_fields['batch']['active'] and $purchase_document_item_custom_view->returnable_quantity) {
                    ///// returnable quantity based on document base stock availibility
                    $additional_stock_id = '';
                    if ($setting_instance->item_additional_fields['size']['active'] && $setting_instance->is_manufacture_switch_on()) {
                        $additional_stock_id = $item['combined_stock_id'];
                    } elseif ($setting_instance->item_additional_fields['size']['active']) {
                        $additional_stock_id = $item['branch_item_size_id'];

                    } elseif ($setting_instance->is_manufacture_switch_on()) {
                        $additional_stock_id = $item['branch_item_inventory_type_id'];

                    }

                    $filter_document_base_stocks = $array_instance->query_in_array($document_base_stocks, array(
                        "branch_item_id" => $item['branch_item_id'],
                        "additional_stock_id" => $additional_stock_id,
                        "batch" => $item['batch'],
                    ),true);
                    $net_document_base_stock = 0;
                    foreach($filter_document_base_stocks as $base_stock){
                        $net_document_base_stock += $base_stock['stock'];
                    }

                    $purchase_document_item_custom_view->returnable_quantity = $this->assistant->number->amount($net_document_base_stock);

                }
            }






            if ($purchase_document_item_custom_view->returnable_quantity or $purchase_document_item_custom_view->receivable_quantity){
                $purchase_document_item_custom_view->line_action = 1;
            }

            //// flat quantities value will be an copy by selected unit
            $purchase_document_item_custom_view->selected_unit_returnable_quantity = $unit_instance->item_unit_quantity($purchase_document_item_custom_view->returnable_quantity,$purchase_document_item->default_unit_id,$purchase_document_item->unit_id,$array_instance->query_in_array(
                $items_units,array(
                "item_id" => $purchase_document_item->item_id
            ),true
            ),$purchase_document_item->default_unit_id);

            $purchase_document_item_custom_view->selected_unit_receivable_quantity = $unit_instance->item_unit_quantity($purchase_document_item_custom_view->receivable_quantity,$purchase_document_item->default_unit_id,$purchase_document_item->unit_id,$array_instance->query_in_array(
                $items_units,array(
                "item_id" => $purchase_document_item->item_id
            ),true
            ),$purchase_document_item->default_unit_id);


            $rack_names = array();
            foreach ($array_instance->query_in_array($racks,array("item_id" => $purchase_document_item->item_id),true) as $rack){
                $rack_names[] = $rack['rack_name'];
            }
            if (!$rack_names){
                $rack_names[] = "Uncategorized";

            }
            $purchase_document_item_custom_view->rack = join(", ",$rack_names);


            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\purchaseItem\Model\purchaseItemDocumentView(),$purchase_document_item),get_object_vars($purchase_document_item_custom_view));

        }


        return $result;

    }
    public function get_purchase_report_data($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $start_date = $requirement['start_date'] ?? '';
        $end_date = $requirement['end_date'] ?? '';
        $receiver_id = $requirement['receiver_id'] ?? '';
        $sale_person_id = $requirement['sale_person_id'] ?? '';
        $branch_id = $requirement['branch_id'] ?? '';
        $item_id = $requirement['item_id'] ?? '';
        $date_type = $requirement['date_type'] ?? '';
        $group_id = $requirement['group_id'] ?? '';
        $category_id = $requirement['category_id'] ?? '';
        $size_id = $requirement['size_id'] ?? '';
        $inventory_type_id = $requirement['inventory_type_id'] ?? '';
        $brand_id = $requirement['brand_id'] ?? '';
        $ctn_number = $requirement['ctn_number'] ?? '';
        $shipping_mark = $requirement['shipping_mark'] ?? '';
        $cmb = $requirement['cmb'] ?? '';
        $weight = $requirement['weight'] ?? '';
        $tracking_number = $requirement['tracking_number'] ?? '';

        $status = $requirement['status'] ?? 'all';
        $memo_number = $requirement['memo_number'] ?? '';

        $settings = new Setting($this->assistant->crud->connection);
        $settings->update_property();
        $settings->update_property();
        $settings->update_item_additional_fields_property();
        $settings->update_required_document_property();
        $settings->set_manufacture_item_additional_field();

        $join_sql = "";

        if ($settings->purchase_tracking_report){
            $join_sql .= "
            left join bill_purchase_custom_fields on bill_purchase_custom_fields.document_id = bill_purchases.document_id 
            ";
        }
        if ($settings->item_additional_fields['size']){
            $join_sql .= " left join branch_item_sizes on branch_item_sizes.branch_item_size_id = bill_purchase_items.branch_item_size_id 
            left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
            left join tags as size_tag on size_tag.id = item_sizes.size_id ";
        }
        if ($settings->is_manufacture_switch_on()){
            $join_sql .= " left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = bill_purchase_items.branch_item_inventory_type_id 
            left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
            left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id ";
        }


        if ($settings->purchase_tracking_report){
            $columns = $this->assistant->crud->columns_by_model(new \App\PurchaseItem\Model\PurchaseItemTrackingReportView());

        }
        else{
            $columns = $this->assistant->crud->columns_by_model(new \App\PurchaseItem\Model\PurchaseItemReportView());

        }
        $sql = "left join documents on documents.document_id = bill_purchase_items.document_id 
        left join bill_purchases on bill_purchases.document_id = bill_purchase_items.document_id 
         left join user_sales_records on user_sales_records.document_id = bill_purchase_items.document_id 
        left join branch_items on branch_items.branch_item_id = bill_purchase_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join item_units on item_units.id = bill_purchase_items.unit_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id  
        left join tags as group_tag on group_tag.id = items.group_id 
        left join tags as category_tag on category_tag.id = items.category_id 
        
        
        $join_sql
        
        where  documents.active != :delete ";
        $data = array(
            ":delete" => 2,
        );

        if ($date_type == 'issue_date'){
            if ($start_date){
                $sql .= " and DATE(bill_purchases.issue_date)>=:start_date ";
                $data[':start_date'] = $start_date;

            }

            if ($end_date){
                $sql .= " and DATE(bill_purchases.issue_date)<=:end_date ";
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




        if ($receiver_id){
            $sql .= " and documents.receiver_id = :user_id ";
            $data[':user_id'] = $receiver_id;

        }
        if ($item_id){
            $sql .= " and items.item_id = :item_id ";
            $data[':item_id'] = $item_id;

        }

        if ($sale_person_id){
            $sql .= " and user_sales_records.user_id = :sale_person_id ";
            $data[':sale_person_id'] = $sale_person_id;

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
        if ($ctn_number){
            $sql .= " and bill_purchase_custom_fields.ctn_number like :ctn_number ";
            $data[':ctn_number'] = "%".$ctn_number."%";

        }
        if ($shipping_mark){
            $sql .= " and bill_purchase_custom_fields.shipping_mark like :shipping_mark ";
            $data[':shipping_mark'] = "%".$shipping_mark."%";

        }
        if ($weight){
            $sql .= " and bill_purchase_custom_fields.weight like :weight ";
            $data[':weight'] = "%".$weight."%";

        }
        if ($cmb){
            $sql .= " and bill_purchase_custom_fields.cmb like :cmb ";
            $data[':cmb'] = "%".$cmb."%";

        }

        if ($tracking_number){
            $sql .= " and bill_purchase_custom_fields.tracking_number like :tracking_number ";
            $data[':tracking_number'] = "%".$tracking_number."%";

        }

        if ($memo_number){
            $sql .= " and bill_purchases.memo_number like :memo_number ";
            $data[':memo_number'] = "%".$memo_number."%";

        }
        
        




        if ($limit){
            $sql .= " limit $skip,$limit ";

        }

        $debugger->data = $this->assistant->crud->retriever("bill_purchase_items",$columns,$sql,$data,true);

        $invoice_total = 0;
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['mark'] = 0;
            if ($date_type == 'issue_date'){
                $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['issue_date']);
            }
            else{
                $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
            }

            $debugger->data[$index]['rate'] = $this->assistant->number->amount($item['rate'],2);
            $debugger->data[$index]['line_total'] = $this->assistant->number->amount($item['line_total'],2);
            $debugger->data[$index]['quantity'] = $this->assistant->number->amount($item['quantity']);

            if ($status == 'all' and $settings->purchase_tracking_report){
                $debugger->data[$index]['mark'] = $item['delivered_quantity'] == $item['flat_quantity'] ? 1 : 0;
            }

            $invoice_total += $debugger->data[$index]['line_total'];

        }

        $debugger->add_property('bill_total',$invoice_total);


        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", 0 ? 0 : 1);
        return $debugger;

    }

    public function item_return_increment($flat_quantity,$branch_item_id,$branch_item_size_id,$branch_item_inventory_type_id,$document_id,$warranty_serial){
        return $this->assistant->crud->modifier("bill_purchase_items",
            "return_quantity = return_quantity + :flat_quantity 
            where document_id = :document_id 
            and branch_item_id = :branch_item_id
            and branch_item_size_id = :branch_item_size_id
            and branch_item_inventory_type_id = :branch_item_inventory_type_id
            and warranty_serial = :warranty_serial
            "
            ,array(
            ":flat_quantity" => $flat_quantity,
            ":branch_item_id" => $branch_item_id,
            ":branch_item_size_id" => $branch_item_size_id,
            ":branch_item_inventory_type_id" => $branch_item_inventory_type_id,
            ":warranty_serial" => $warranty_serial,
            ":document_id" => $document_id
        ));

    }
    
    public function item_receive_increment($flat_quantity,$branch_item_id,$branch_item_size_id,$branch_item_inventory_type_id,$document_id,$warranty_serial){
        return $this->assistant->crud->modifier("bill_purchase_items",
            "delivered_quantity = delivered_quantity + :flat_quantity 
            where document_id = :document_id 
            and branch_item_id = :branch_item_id
            and branch_item_size_id = :branch_item_size_id
            and branch_item_inventory_type_id = :branch_item_inventory_type_id
            and warranty_serial = :warranty_serial
            "
            ,array(
            ":flat_quantity" => $flat_quantity,
            ":branch_item_id" => $branch_item_id,
            ":branch_item_size_id" => $branch_item_size_id,
            ":branch_item_inventory_type_id" => $branch_item_inventory_type_id,
            ":warranty_serial" => $warranty_serial,
            ":document_id" => $document_id
        ));

    }

    public function item_canceled_increment($flat_quantity,$branch_item_id,$branch_item_size_id,$branch_item_inventory_type_id,$document_id){
        return $this->assistant->crud->modifier("bill_purchase_items",
            "canceled_quantity = canceled_quantity + :flat_quantity 
            where document_id = :document_id 
            and branch_item_id = :branch_item_id 
            and branch_item_size_id = :branch_item_size_id 
            and branch_item_inventory_type_id = :branch_item_inventory_type_id 
            ",array(
                ":flat_quantity" => $flat_quantity,
                ":branch_item_id" => $branch_item_id,
                ":branch_item_size_id" => $branch_item_size_id,
                ":branch_item_inventory_type_id" => $branch_item_inventory_type_id,
                ":document_id" => $document_id
            ));

    }
    
    public function get_purchase_item($branch_item_id,$branch_item_size_id,$branch_item_inventory_type_id,$document_id){
        return $this->assistant->crud->retriever("bill_purchase_items","id",
            "
            where document_id = :document_id 
            and branch_item_id = :branch_item_id
            and branch_item_size_id = :branch_item_size_id
            and branch_item_inventory_type_id = :branch_item_inventory_type_id
            "
            ,array(
            ":branch_item_id" => $branch_item_id,
            ":branch_item_size_id" => $branch_item_size_id,
            ":branch_item_inventory_type_id" => $branch_item_inventory_type_id,
            ":document_id" => $document_id
        ));

    }


}