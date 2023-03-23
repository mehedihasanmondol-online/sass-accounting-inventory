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

                $purchase_document_item_custom_view->returnable_quantity = $this->assistant->number->amount($net_document_base_stock);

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