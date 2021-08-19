<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/2/2021
 * Time: 1:23 PM
 */

class SaleItem
{
    public $model;
    public $assistant;

    use \App\SaleItem\Model\SaleItemTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\SaleItem\Model\SaleItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("invoice_sale_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_copy_sale_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleItem\Model\SaleItemCopyView());
        $sql = " 
        where invoice_sale_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        return $result = $this->assistant->crud->retriever("invoice_sale_items",$columns,$sql,$data,true);
    }

    public function get_sale_items($document_id){
        $unit_instance = new Unit($this->assistant->crud->connection);
        $array_instance = new ArrayAction();
        $columns = $this->assistant->crud->columns_by_model(new App\SaleItem\Model\SaleItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = invoice_sale_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = invoice_sale_items.unit_id  
        left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id 
        left join documents on documents.document_id = invoice_sale_items.document_id 
        where invoice_sale_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("invoice_sale_items",$columns,$sql,$data,true);

        $item_ids = array();

        foreach ($result as $item){
            $item_ids[] = $item['item_id'];
        }
        $items_units = $unit_instance->get_multiple_item_units($item_ids);

        foreach ($result as $index => $item){
            $sale_document_item = new \App\SaleItem\Model\SaleItemDocumentView();
            foreach ($item as $key => $value){
                $sale_document_item->$key = $value;
            }
            $sale_document_item->delivered_quantity = $this->assistant->number->amount($sale_document_item->delivered_quantity);
            $sale_document_item->bonus_quantity = $this->assistant->number->amount($sale_document_item->bonus_quantity);
            $sale_document_item->return_quantity = $this->assistant->number->amount($sale_document_item->return_quantity);
            $sale_document_item->canceled_quantity = $this->assistant->number->amount($sale_document_item->canceled_quantity);
            $sale_document_item->flat_quantity = $this->assistant->number->amount($sale_document_item->flat_quantity);
            $sale_document_item->quantity = $this->assistant->number->amount($sale_document_item->quantity);
            $sale_document_item->delivered_bonus_quantity = $this->assistant->number->amount($sale_document_item->delivered_bonus_quantity);

            $sale_document_item->rate = $this->assistant->number->amount($sale_document_item->rate,2);
            $sale_document_item->line_total = $this->assistant->number->amount($sale_document_item->line_total,2);
            $sale_document_item->vat = $this->assistant->number->amount($sale_document_item->vat,2);
            $sale_document_item->grand_line_total = $this->assistant->number->amount($sale_document_item->grand_line_total,2);


            $sale_document_item_custom_view = new \App\SaleItem\Model\SaleItemDocumentCustomPropertyView();

            $sale_document_item_custom_view->adjustable_quantity = $this->assistant->number->amount($sale_document_item->flat_quantity + $sale_document_item->bonus_quantity - ( $sale_document_item->delivered_quantity + $sale_document_item->canceled_quantity + $sale_document_item->delivered_bonus_quantity ));
            if ($sale_document_item->delivered_quantity and $sale_document_item->return_quantity < $sale_document_item->delivered_quantity  + $sale_document_item->delivered_bonus_quantity){
                $sale_document_item_custom_view->return_possibility = 1;
            }

            if ($sale_document_item_custom_view->adjustable_quantity <= 0 ){
                $sale_document_item_custom_view->adjustable_quantity = 0;
            }

            if ($sale_document_item_custom_view->adjustable_quantity or $sale_document_item_custom_view->return_possibility){
                $sale_document_item_custom_view->line_action = 1;
            }
            $sale_document_item_custom_view->undelivered_bonus_quantity = $this->assistant->number->amount($sale_document_item->bonus_quantity - $sale_document_item->delivered_bonus_quantity);


            //// flat quantities value will be an copy by selected unit
            $sale_document_item_custom_view->selected_unit_adjustable_quantity = $unit_instance->item_unit_quantity($sale_document_item_custom_view->adjustable_quantity,$sale_document_item->default_unit_id,$sale_document_item->unit_id,$array_instance->query_in_array(
                $items_units,array(
                    "item_id" => $sale_document_item->item_id
            ),true
            ),$sale_document_item->default_unit_id);

            $sale_document_item_custom_view->selected_unit_bonus_quantity = $unit_instance->item_unit_quantity($sale_document_item->bonus_quantity,$sale_document_item->default_unit_id,"default",$array_instance->query_in_array($items_units,array(
                "item_id" => $sale_document_item->item_id
            ),true),$sale_document_item->default_unit_id);


            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\SaleItem\Model\SaleItemDocumentView(),$sale_document_item),get_object_vars($sale_document_item_custom_view));

        }
        return $result;

    }


    public function item_delivered_increment($flat_quantity,$branch_item_id,$document_id){
        return $this->assistant->crud->modifier("invoice_sale_items","delivered_quantity = delivered_quantity + :flat_quantity where document_id = :document_id and branch_item_id = :branch_item_id",array(
            ":flat_quantity" => $flat_quantity,
            ":branch_item_id" => $branch_item_id,
            ":document_id" => $document_id
        ));

    }

    public function item_bonus_delivered_increment($flat_quantity,$branch_item_id,$document_id){
        return $this->assistant->crud->modifier("invoice_sale_items","delivered_bonus_quantity = delivered_bonus_quantity + :flat_quantity where document_id = :document_id and branch_item_id = :branch_item_id",array(
            ":flat_quantity" => $flat_quantity,
            ":branch_item_id" => $branch_item_id,
            ":document_id" => $document_id
        ));

    }

    public function item_canceled_increment($flat_quantity,$branch_item_id,$document_id){
        return $this->assistant->crud->modifier("invoice_sale_items","canceled_quantity = canceled_quantity + :flat_quantity where document_id = :document_id and branch_item_id = :branch_item_id",array(
            ":flat_quantity" => $flat_quantity,
            ":branch_item_id" => $branch_item_id,
            ":document_id" => $document_id
        ));

    }

    public function item_return_increment($flat_quantity,$branch_item_id,$document_id){
        return $this->assistant->crud->modifier("invoice_sale_items","return_quantity = return_quantity + :flat_quantity where document_id = :document_id and branch_item_id = :branch_item_id",array(
            ":flat_quantity" => $flat_quantity,
            ":branch_item_id" => $branch_item_id,
            ":document_id" => $document_id
        ));

    }
    public function item_change_increment($flat_quantity,$branch_item_id,$document_id){
        return $this->assistant->crud->modifier("invoice_sale_items","changed_quantity = changed_quantity + :flat_quantity where document_id = :document_id and branch_item_id = :branch_item_id",array(
            ":flat_quantity" => $flat_quantity,
            ":branch_item_id" => $branch_item_id,
            ":document_id" => $document_id
        ));

    }



}