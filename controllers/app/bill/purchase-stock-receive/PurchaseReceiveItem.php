<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/12/2021
 * Time: 1:06 AM
 */

class PurchaseReceiveItem
{
    public $model;
    public $assistant;

    use \App\PurchaseReceiveItem\Model\PurchaseReceiveItemTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\PurchaseReceiveItem\Model\PurchaseReceiveItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        $this->assistant->crud->creator("bill_purchase_receive_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }

    public function get_receive_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseReceiveItem\Model\PurchaseReceiveItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = bill_purchase_receive_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = bill_purchase_receive_items.unit_id  
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = bill_purchase_receive_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = bill_purchase_receive_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        left join bill_purchase_receives on bill_purchase_receives.document_id = bill_purchase_receive_items.document_id 
        
     
        where bill_purchase_receive_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("bill_purchase_receive_items",$columns,$sql,$data,true);

        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();

        $document_item_row_ids = array();
        foreach ($result as $item){
            $document_item_row_ids[] = $item['id'];
        }

        $items_serials = array();
        if ($setting_instance->item_warranty){
            $items_serials = (new PurchaseReceiveItemWarrantySerial($this->assistant->crud->connection))->get_multiple_bill_purchase_receive_item_warranty_serials($document_item_row_ids);

        }

        foreach ($result as $index => $item){
            $return_document_item = new \App\PurchaseReceiveItem\Model\PurchaseReceiveItemDocumentView();
            foreach ($item as $key => $value){
                $return_document_item->$key = $value;
            }
            $return_document_item->flat_quantity = $this->assistant->number->amount($return_document_item->flat_quantity);
            $return_document_item->quantity = $this->assistant->number->amount($return_document_item->quantity);
            $return_document_item->rate = $this->assistant->number->amount($return_document_item->rate,2);
            $return_document_item->line_total = $this->assistant->number->amount($return_document_item->line_total,2);

            $return_document_item_property_view = new \App\PurchaseReceiveItem\Model\PurchaseReceiveItemPropertyView();
            if ($setting_instance->item_warranty and $item['warranty_switch']) {
                ///// serials name generate
                $serial_names = array();
                $warranty_serials = array();
                foreach ((new ArrayAction())->query_in_array($items_serials,array("document_item_row_id" => $item['id']),true) as $serial_item){
                    $serial_names[] = $serial_item['warranty_serial_name'];
                    $warranty_serials[] = $serial_item['warranty_serial'];
                }
                $return_document_item_property_view->warranty_serial_name = join(", ",$serial_names);
                $return_document_item_property_view->warranty_serial_ids = $warranty_serials;

            }

            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\PurchaseReceiveItem\Model\PurchaseReceiveItemDocumentView(),$return_document_item),get_object_vars($return_document_item_property_view));

        }
        return $result;

    }

    public function get_purchase_receive_items($purchase_document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseReceiveItem\Model\PurchaseReturnChangeItemDocumentView());
        $sql = "left join bill_purchase_receives on bill_purchase_receives.document_id = bill_purchase_receive_items.document_id 
        left join documents on documents.document_id = bill_purchase_receive_items.document_id 
         left join branch_items on branch_items.branch_item_id = bill_purchase_receive_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = bill_purchase_receive_items.unit_id  
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = bill_purchase_receive_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = bill_purchase_receive_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        
        where bill_purchase_receives.document_id_of = :document_id and documents.active != :delete";
        $data = array(
            ":document_id" => $purchase_document_id,
            ":delete" => 2,
        );

        $result = $this->assistant->crud->retriever("bill_purchase_receive_items",$columns,$sql,$data,true);

        foreach ($result as $index => $item){
            $return_document_item = new \App\PurchaseReceiveItem\Model\PurchaseReturnChangeItemDocumentView();
            foreach ($item as $key => $value){
                $return_document_item->$key = $value;
            }
            $return_document_item->time = $this->assistant->time->text_date_time(TIME_FORMAT,$return_document_item->time);

            $return_document_item->flat_quantity = $this->assistant->number->amount($return_document_item->flat_quantity);
            $return_document_item->quantity = $this->assistant->number->amount($return_document_item->quantity);
            $return_document_item->rate = $this->assistant->number->amount($return_document_item->rate,2);
            $return_document_item->line_total = $this->assistant->number->amount($return_document_item->line_total,2);

            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\PurchaseReceiveItem\Model\PurchaseReturnChangeItemDocumentView(),$return_document_item));

        }
        return $result;

    }

    public function get_returnable_items($receiver_id,$branch_item_ids,$document_ids=array()){

        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();
        $setting_instance->update_item_additional_fields_property();
        $setting_instance->update_required_document_property();

        $setting_instance->set_manufacture_item_additional_field();

        $excludes = array();

        foreach (($_REQUEST['exclude_challan_id'] ?? array()) as $index => $challan_id ){
            if ($challan_id){
                $excludes[] = array(
                    "challan_id" => $challan_id,
                    "branch_item_inventory_type_id" => $_REQUEST['branch_item_inventory_type_id'][$index],
                    "branch_item_size_id" => $_REQUEST['branch_item_size_id'][$index],
                    "batch" => $_REQUEST['batch'][$index],
                    "warranty_serial" => $_REQUEST['warranty_serial'][$index],
                );
            }

        }

        if (gettype($branch_item_ids) != 'array'){
            $branch_item_ids = explode(",",$branch_item_ids);
        }
        $join_branch_item_ids = $this->assistant->crud->sql_in_maker($branch_item_ids);


        $columns = $this->assistant->crud->columns_by_model(new \App\PurchaseReceiveItem\Model\PurchaseReceiveItemReturnableView());
        $sql = " left join bill_purchase_receives on bill_purchase_receives.document_id = bill_purchase_receive_items.document_id 
        left join documents as sale_document on sale_document.document_id = bill_purchase_receives.document_id_of 
        left join documents on documents.document_id = bill_purchase_receive_items.document_id 
        left join branch_items on branch_items.branch_item_id = bill_purchase_receive_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join item_units on item_units.id = bill_purchase_receive_items.unit_id  
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = bill_purchase_receive_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = bill_purchase_receive_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        left join item_batches on item_batches.id = bill_purchase_receive_items.batch 
        
        where documents.receiver_id = :receiver_id  and bill_purchase_receive_items.branch_item_id in($join_branch_item_ids)  and 
        documents.branch_id = :branch_id and documents.active != :delete 
        
        ";

        $data = array(
            ":receiver_id" => $receiver_id,
            ":delete" => 2,
            ":branch_id" => $this->assistant->client->logged_branch_id(),
        );

        if ($excludes){
            foreach ($excludes as $exclude){
                $line_strings = array();
                $line_strings[] = " bill_purchase_receive_items.document_id = '".$exclude['challan_id']."' ";
                $line_strings[] = " bill_purchase_receive_items.branch_item_size_id = '".$exclude['branch_item_size_id']."' ";
                $line_strings[] = " bill_purchase_receive_items.branch_item_inventory_type_id = '".$exclude['branch_item_inventory_type_id']."' ";
                $line_strings[] = " bill_purchase_receive_items.batch = '".$exclude['batch']."' ";
                $line_strings[] = " bill_purchase_receive_items.warranty_serial = '".$exclude['warranty_serial']."' ";
                $sql .= " and not (". join(" and ",$line_strings).") ";
            }
        }

        if ($document_ids){
            $join_document_ids = $this->assistant->crud->sql_in_maker($document_ids);
            $sql .= " and bill_purchase_receive_items.document_id in($join_document_ids) ";
        }


        $sql .= ' having adjustable_quantity > 0 order by documents.time desc ';
        $result = $this->assistant->crud->retriever("bill_purchase_receive_items",$columns,$sql,$data,true);
        $item_ids = array();
        $document_item_row_ids = array();
        $array_instance = new ArrayAction();
        $unit_instance = new Unit($this->assistant->crud->connection);
        $batches = array();

        foreach ($result as $index => $item){
            $item_ids[] = $item['item_id'];
            $document_item_row_ids[] = $item['id'];
            $batches[] = $item['batch'];
        }

        $items_units = $unit_instance->get_multiple_item_units($item_ids);

        $items_serials = array();
        if ($setting_instance->item_warranty){
            $items_serials = (new PurchaseReceiveItemWarrantySerial($this->assistant->crud->connection))->get_multiple_bill_purchase_receive_item_warranty_serials($document_item_row_ids);
        }

        $document_base_stocks = array();
        if ($setting_instance->item_additional_fields['batch']['active']){
            $document_base_stocks = (new DocumentBaseStock($this->assistant->crud->connection))->get_multiple_batch_wise_document_base_stocks($batches);

        }



        foreach ($result as $index => $item){
            $delivery_challan_returnable_item = new \App\PurchaseReceiveItem\Model\PurchaseReceiveItemReturnableView();

            foreach ($item as $key => $value){
                $delivery_challan_returnable_item->$key = $value;
            }



            $delivery_challan_returnable_item->adjustable_quantity = $this->assistant->number->amount($delivery_challan_returnable_item->adjustable_quantity);
            $delivery_challan_returnable_item->rate = $this->assistant->number->amount($delivery_challan_returnable_item->rate);
            $delivery_challan_returnable_item->time = $this->assistant->time->text_date_time(TIME_FORMAT,$delivery_challan_returnable_item->time);

            $delivery_challan_returnable_item_custom_property_view = new \App\PurchaseReceiveItem\Model\PurchaseReceiveItemReturnableCustomPropertyView();

            if ($setting_instance->item_warranty and $item['warranty_switch']) {
                ///// serials name generate
                $net_returnable_stock = 0;

                $filter_serials = $array_instance->query_in_array($items_serials,array("document_item_row_id" => $item['id']),true);
                foreach ($filter_serials as $s_index => $serial_item){
                    if (!$serial_item['adjusted']){
                        $net_returnable_stock += 1;
                    }
                    else{
                        unset($filter_serials[$s_index]);
                    }
                }
                $filter_serials = array_values($filter_serials);

                $delivery_challan_returnable_item_custom_property_view->warranty_serials = $filter_serials;
                $delivery_challan_returnable_item_custom_property_view->warranty_days_remain = $this->assistant->time->days_remain($item['warranty_expire']);

                if ($delivery_challan_returnable_item_custom_property_view->warranty_days_remain > 0){
                    $delivery_challan_returnable_item_custom_property_view->warranty_days_remain .= " Days left";
                }
                else{
                    $delivery_challan_returnable_item_custom_property_view->warranty_days_remain = " expire";
                }

                $delivery_challan_returnable_item->adjustable_quantity = $this->assistant->number->amount($net_returnable_stock);



            }

            if ($setting_instance->item_additional_fields['batch']['active']) {
                ///// returnable quantity based on document base stock availibility
                $additional_stock_id = '';
                if ($setting_instance->item_additional_fields['size']['active'] and $setting_instance->is_manufacture_switch_on()) {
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

                if ($delivery_challan_returnable_item->adjustable_quantity < $net_document_base_stock){
                    $net_document_base_stock = $delivery_challan_returnable_item->adjustable_quantity;
                }

                $delivery_challan_returnable_item->adjustable_quantity = $this->assistant->number->amount($net_document_base_stock);

            }


            $delivery_challan_returnable_item_custom_property_view->selected_unit_adjustable_quantity = $unit_instance->item_unit_quantity($delivery_challan_returnable_item->adjustable_quantity,$delivery_challan_returnable_item->default_unit_id,$delivery_challan_returnable_item->unit_id,$array_instance->query_in_array($items_units,array(
                "item_id" => $delivery_challan_returnable_item->item_id
            ),true),$delivery_challan_returnable_item->default_unit_id);

            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\DeliveryChallanItem\Model\DeliveryChallanItemReturnableView(),$delivery_challan_returnable_item),get_object_vars($delivery_challan_returnable_item_custom_property_view));


        }

        return $result;
    }

    public function item_return_increment($flat_quantity,$branch_item_id,$branch_item_size_id,$branch_item_inventory_type_id,$batch,$document_id,$warranty_serial){
        return $this->assistant->crud->modifier("bill_purchase_receive_items",
            "return_quantity = return_quantity + :flat_quantity 
            where document_id = :document_id
             and branch_item_id = :branch_item_id
             and branch_item_size_id = :branch_item_size_id
            and branch_item_inventory_type_id = :branch_item_inventory_type_id
            and batch = :batch 
            and warranty_serial = :warranty_serial 
             ",array(
                ":flat_quantity" => $flat_quantity,
                ":branch_item_id" => $branch_item_id,
                ":branch_item_size_id" => $branch_item_size_id,
                ":branch_item_inventory_type_id" => $branch_item_inventory_type_id,
                ":batch" => $batch,
                ":warranty_serial" => $warranty_serial,
                ":document_id" => $document_id
            ));

    }



}