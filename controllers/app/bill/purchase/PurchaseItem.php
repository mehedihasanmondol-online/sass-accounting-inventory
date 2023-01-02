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
        
        left join item_warranty_serials on item_warranty_serials.id = bill_purchase_items.warranty_serial 
        
        
        where bill_purchase_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("bill_purchase_items",$columns,$sql,$data,true);

        $item_ids = array();

        $batch = "";
        $warranty_serials = array();
        foreach ($result as $item){
            $item_ids[] = $item['item_id'];
            $warranty_serials[] = $item['warranty_serial'];
        }

        $items_units = $unit_instance->get_multiple_item_units($item_ids);

        $document_base_stocks = array();
        if ($setting_instance->item_additional_fields['batch']['active']){
            $document_base_stocks = (new DocumentBaseStock($this->assistant->crud->connection))->get_batch_wise_document_base_stocks($batch);

        }
        if ($setting_instance->item_warranty){
            $document_base_stocks = (new DocumentBaseStock($this->assistant->crud->connection))->get_warranty_serial_wise_document_base_stocks($warranty_serials);

        }


        foreach ($result as $index => $item){
            $purchase_document_item = new \App\PurchaseItem\Model\PurchaseItemDocumentView();
            foreach ($item as $key => $value){
                $purchase_document_item->$key = $value;
            }
            $purchase_document_item->return_quantity = $this->assistant->number->amount($purchase_document_item->return_quantity);
            $purchase_document_item->flat_quantity = $this->assistant->number->amount($purchase_document_item->flat_quantity);
            $purchase_document_item->quantity = $this->assistant->number->amount($purchase_document_item->quantity);

            $purchase_document_item->rate = $this->assistant->number->amount($purchase_document_item->rate,2);
            $purchase_document_item->line_total = $this->assistant->number->amount($purchase_document_item->line_total,2);
            $purchase_document_item->vat = $this->assistant->number->amount($purchase_document_item->vat,2);
            $purchase_document_item->flat_vat = $this->assistant->number->amount($purchase_document_item->flat_vat,2);
            $purchase_document_item->grand_line_total = $this->assistant->number->amount($purchase_document_item->grand_line_total,2);


            $purchase_document_item_custom_view = new \App\PurchaseItem\Model\PurchaseItemDocumentCustomPropertyView();
            $purchase_document_item_custom_view->returnable_quantity = $this->assistant->number->amount($purchase_document_item->flat_quantity - $purchase_document_item->return_quantity);


            if ($setting_instance->item_additional_fields['batch']['active'] or $setting_instance->item_warranty) {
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
                    "warranty_serial" => $item['warranty_serial'],
                ),true);
                $net_document_base_stock = 0;
                foreach($filter_document_base_stocks as $base_stock){
                    $net_document_base_stock += $base_stock['stock'];
                }

                $purchase_document_item_custom_view->returnable_quantity = $net_document_base_stock;

                $purchase_document_item_custom_view->returnable_quantity = $this->assistant->number->amount($purchase_document_item_custom_view->returnable_quantity);

            }

            if ($purchase_document_item_custom_view->returnable_quantity){
                $purchase_document_item_custom_view->line_action = 1;
            }

            //// flat quantities value will be an copy by selected unit
            $purchase_document_item_custom_view->selected_unit_returnable_quantity = $unit_instance->item_unit_quantity($purchase_document_item_custom_view->returnable_quantity,$purchase_document_item->default_unit_id,$purchase_document_item->unit_id,$array_instance->query_in_array(
                $items_units,array(
                "item_id" => $purchase_document_item->item_id
            ),true
            ),$purchase_document_item->default_unit_id);


            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\purchaseItem\Model\purchaseItemDocumentView(),$purchase_document_item),get_object_vars($purchase_document_item_custom_view));

        }

        /// warranty serials group create
        if ($setting_instance->item_warranty){
            foreach ($result as $index => $item){
                $number_type_fields = array("return_quantity","flat_quantity","quantity","rate","line_total","","vat","flat_vat","grand_line_total","returnable_quantity","line_action","selected_unit_returnable_quantity");
                $warranty_serials = array();
                $filter = $array_instance->filter_in_array($result,array(
                    "branch_item_id" => $item['branch_item_id'],
                    "branch_item_inventory_type_id" => $item['branch_item_inventory_type_id'],
                    "branch_item_size_id" => $item['branch_item_size_id'],
                    "batch" => $item['batch'],
                ),true);
                $adjustable_quantity = 0;
                $selected_unit_adjustable_quantity = 0;
                $number_field_values = array();
                foreach ($number_type_fields as $type_field){
                    $number_field_values[$type_field] = 0;
                }

                foreach ($filter as $f){
                    $warranty_serials[] = array(
                        "serial" => $f['warranty_serial_name'],
                        "serial_id" => $f['warranty_serial'],
                    );

                    $adjustable_quantity += $f['adjustable_quantity'];
                    $selected_unit_adjustable_quantity += $f['selected_unit_adjustable_quantity'];

                    foreach ($number_type_fields as $type_field){
                        $number_field_values[$type_field] += $f[$type_field];
                    }

                }

                $result[$index]['warranty_serials'] = $warranty_serials;


            }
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

}