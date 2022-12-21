<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 9:39 AM
 */

class SaleDraftItem
{
    public $model;
    public $assistant;

    use \App\SaleItem\Model\SaleItemTrait;
    public function __construct($connection = null)
    {
        $this->model = new App\SaleDraftItem\Model\SaleDraftItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("invoice_draft_sale_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_draft_sale_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleDraftItem\Model\SaleDraftCopyItemView());
        $sql = " 
        where invoice_draft_sale_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("invoice_draft_sale_items",$columns,$sql,$data,true);
        foreach ($result as $index => $item) {
            $sale_draft_document_item = new \App\SaleDraftItem\Model\SaleDraftCopyItemView();
            foreach ($item as $key => $value) {
                $sale_draft_document_item->$key = $value;
            }

            $sale_draft_document_item->quantity = $this->assistant->number->amount($sale_draft_document_item->quantity);

            $sale_draft_document_item->rate = $this->assistant->number->amount($sale_draft_document_item->rate, 2);
            $sale_draft_document_item->flat_vat = $this->assistant->number->amount($sale_draft_document_item->flat_vat, 2);

            $result[$index] = $this->assistant->crud->object_vars_by_model(new \App\SaleDraftItem\Model\SaleDraftCopyItemView(),$sale_draft_document_item);
        }
        return $result;
    }

    public function get_requisition_items($document_id){
        $unit_instance = new Unit($this->assistant->crud->connection);
        $array_instance = new ArrayAction();
        
        $columns = $this->assistant->crud->columns_by_model(new App\SaleDraftItem\Model\SaleDraftRequisitionItemView());
        $sql = "  left join branch_items on branch_items.branch_item_id = invoice_draft_sale_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = invoice_draft_sale_items.unit_id  
        left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id 
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = invoice_draft_sale_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = invoice_draft_sale_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        where invoice_draft_sale_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("invoice_draft_sale_items",$columns,$sql,$data,true);

        $item_ids = array();

        foreach ($result as $item){
            $item_ids[] = $item['item_id'];
        }
        $items_units = $unit_instance->get_multiple_item_units($item_ids);

        $racks = (new Rack($this->assistant->crud->connection))->get_multiple_item_racks($item_ids);

        foreach ($result as $index => $item) {
            $sale_draft_document_item = new \App\SaleDraftItem\Model\SaleDraftRequisitionItemView();
            foreach ($item as $key => $value) {
                $sale_draft_document_item->$key = $value;
            }

            $sale_draft_document_item->delivered_quantity = $this->assistant->number->amount($sale_draft_document_item->delivered_quantity);
            $sale_draft_document_item->bonus_quantity = $this->assistant->number->amount($sale_draft_document_item->bonus_quantity);
            $sale_draft_document_item->bonus_amount = $this->assistant->number->amount($sale_draft_document_item->bonus_amount);
            $sale_draft_document_item->return_quantity = $this->assistant->number->amount($sale_draft_document_item->return_quantity);
            $sale_draft_document_item->canceled_quantity = $this->assistant->number->amount($sale_draft_document_item->canceled_quantity);
            $sale_draft_document_item->flat_quantity = $this->assistant->number->amount($sale_draft_document_item->flat_quantity);
            $sale_draft_document_item->quantity = $this->assistant->number->amount($sale_draft_document_item->quantity);
            $sale_draft_document_item->delivered_bonus_quantity = $this->assistant->number->amount($sale_draft_document_item->delivered_bonus_quantity);

            $sale_draft_document_item->rate = $this->assistant->number->amount($sale_draft_document_item->rate,2);
            $sale_draft_document_item->line_total = $this->assistant->number->amount($sale_draft_document_item->line_total,2);
            $sale_draft_document_item->flat_vat = $this->assistant->number->amount($sale_draft_document_item->flat_vat,2);
            $sale_draft_document_item->grand_line_total = $this->assistant->number->amount($sale_draft_document_item->grand_line_total,2);




            $sale_draft_document_item_custom_view = new \App\SaleDraftItem\Model\SaleItemDocumentRequisitionCustomPropertyView();

            $sale_draft_document_item_custom_view->adjustable_quantity = $this->assistant->number->amount($sale_draft_document_item->flat_quantity + $sale_draft_document_item->bonus_quantity - ( $sale_draft_document_item->delivered_quantity + $sale_draft_document_item->canceled_quantity + $sale_draft_document_item->delivered_bonus_quantity ));
            if ($sale_draft_document_item->delivered_quantity and $sale_draft_document_item->return_quantity < $sale_draft_document_item->delivered_quantity  + $sale_draft_document_item->delivered_bonus_quantity){
                $sale_draft_document_item_custom_view->return_possibility = 1;
            }

            if ($sale_draft_document_item_custom_view->adjustable_quantity <= 0 ){
                $sale_draft_document_item_custom_view->adjustable_quantity = 0;
            }

            if ($sale_draft_document_item_custom_view->adjustable_quantity or $sale_draft_document_item_custom_view->return_possibility){
                $sale_draft_document_item_custom_view->line_action = 1;
            }
            $sale_draft_document_item_custom_view->undelivered_bonus_quantity = $this->assistant->number->amount($sale_draft_document_item->bonus_quantity - $sale_draft_document_item->delivered_bonus_quantity);


            //// flat quantities value will be an copy by selected unit
            $sale_draft_document_item_custom_view->selected_unit_adjustable_quantity = $unit_instance->item_unit_quantity($sale_draft_document_item_custom_view->adjustable_quantity,$sale_draft_document_item->default_unit_id,$sale_draft_document_item->unit_id,$array_instance->query_in_array(
                $items_units,array(
                "item_id" => $sale_draft_document_item->item_id
            ),true
            ),$sale_draft_document_item->default_unit_id);

            $sale_draft_document_item_custom_view->selected_unit_bonus_quantity = $unit_instance->item_unit_quantity($sale_draft_document_item->bonus_quantity,$sale_draft_document_item->default_unit_id,"default",$array_instance->query_in_array($items_units,array(
                "item_id" => $sale_draft_document_item->item_id
            ),true),$sale_draft_document_item->default_unit_id);

            $rack_names = array();
            foreach ($racks as $rack){
                $rack_names[] = $rack['rack_name'];
            }
            if (!$rack_names){
                $rack_names[] = "Uncategorized";

            }
            $sale_draft_document_item_custom_view->rack = join(",",$rack_names);






            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\SaleDraftItem\Model\SaleDraftRequisitionItemView(),$sale_draft_document_item),get_object_vars($sale_draft_document_item_custom_view));
        }
        return $result;
    }

    public function remove_draft_sale_items($document_id){
        return $this->assistant->crud->deleter("invoice_draft_sale_items","where document_id = :document_id",array(
            ":document_id" => $document_id
        ));
    }

}