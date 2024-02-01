<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/12/2021
 * Time: 2:04 PM
 */

class StockRequisitionItem
{
    public $model;
    public $assistant;

    use \App\StockRequisitionItem\Model\StockRequisitionItemTrait;

    public $table_name = "stock_requisition_items";

    public function __construct($connection = null)
    {
        $this->model = new App\StockRequisitionItem\Model\StockRequisitionItem();
        $this->assistant = new CommonAssistant($connection);

    }
    
    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\StockRequisitionItem\Model\StockRequisitionItemView());
        $sql = "left join documents on documents.id = stock_requisition_items.id 
        where stock_requisition_items.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("stock_requisition_items",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }
    public function create(){
        return $this->assistant->crud->creator("stock_requisition_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_stock_requisition_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\StockRequisitionItem\Model\StockRequisitionItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = stock_requisition_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = stock_requisition_items.unit_id  
        left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id 
        
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = stock_requisition_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = stock_requisition_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        left join item_batches on item_batches.id = stock_requisition_items.batch 
        
        left join documents on documents.document_id = stock_requisition_items.document_id 
        where stock_requisition_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("stock_requisition_items",$columns,$sql,$data,true);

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
            $items_serials = (new StockRequisitionItemWarrantySerial($this->assistant->crud->connection))->get_multiple_bill_stock_requisition_item_warranty_serials($document_item_row_ids);

        }

        $array_instance = new ArrayAction();
        $unit_instance = new Unit($this->assistant->crud->connection);

        $items_units = $unit_instance->get_multiple_item_units($item_ids);

        foreach ($result as $index => $item){
            $StockRequisition_document_item = new \App\StockRequisitionItem\Model\StockRequisitionItemDocumentView();
            foreach ($item as $key => $value){
                $StockRequisition_document_item->$key = $value;
            }
            $StockRequisition_document_item->flat_quantity = $this->assistant->number->amount($StockRequisition_document_item->flat_quantity);
            $StockRequisition_document_item->quantity = $this->assistant->number->amount($StockRequisition_document_item->quantity);
            $StockRequisition_document_item->delivered_quantity = $this->assistant->number->amount($StockRequisition_document_item->delivered_quantity);
            $StockRequisition_document_item->confirmed_quantity = $this->assistant->number->amount($StockRequisition_document_item->confirmed_quantity);

            $StockRequisition_document_item->rate = $this->assistant->number->amount($StockRequisition_document_item->rate,2);
            $StockRequisition_document_item->line_total = $this->assistant->number->amount($StockRequisition_document_item->line_total,2);
            $StockRequisition_document_item->grand_line_total = $this->assistant->number->amount($StockRequisition_document_item->grand_line_total,2);
            $StockRequisition_document_item->storage_rate = $this->assistant->number->amount($StockRequisition_document_item->storage_rate,2);



            $StockRequisition_item_custom_view = new \App\StockRequisitionItem\Model\StockRequisitionItemPropertyView();

            //// flat quantities value will be an copy by selected unit
            $StockRequisition_item_custom_view->adjustable_quantity = $StockRequisition_document_item->confirmed_quantity - $StockRequisition_document_item->delivered_quantity ;
            $StockRequisition_item_custom_view->selected_unit_adjustable_quantity = $unit_instance->item_unit_quantity($StockRequisition_item_custom_view->adjustable_quantity,$StockRequisition_document_item->default_unit_id,$StockRequisition_document_item->unit_id,$array_instance->query_in_array(
                $items_units,array(
                "item_id" => $StockRequisition_document_item->item_id
            ),true
            ),$StockRequisition_document_item->default_unit_id);

            if ($setting_instance->item_warranty and $item['warranty_switch']) {
                ///// serials name generate
                $serial_names = array();
                $filter_serials = $array_instance->query_in_array($items_serials,array("document_item_row_id" => $item['id']),true);
                foreach ($filter_serials as $serial_item){
                    $warranty_serials[] = $serial_item['warranty_serial'];
                    $serial_names[] = $serial_item['warranty_serial_name'];

                }

                $StockRequisition_item_custom_view->warranty_serial_name = join(", ",$serial_names);
            }
            

            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\StockRequisitionItem\Model\StockRequisitionItemDocumentView(),$StockRequisition_document_item),get_object_vars($StockRequisition_item_custom_view));

        }
        return $result;

    }

    public function update_delivered_quantity($quantity,$document_id,$branch_item_id,$branch_item_size_id,$branch_item_inventory_type_id,$batch,$warranty_serial){

        return $this->assistant->crud->modifier("stock_requisition_items","where 
        document_id = :document_id 
         and branch_item_id = :branch_item_id 
         and branch_item_size_id = :branch_item_size_id 
         and branch_item_inventory_type_id = :branch_item_inventory_type_id 
         and batch = :batch 
         and warranty_serial = :warranty_serial 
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
            )

        ));
    }

    public function update_fields($id,$updates){
        return $this->assistant->crud->modifier("stock_requisition_items","where 
        id = :id 
         ",array(
            "updates" => $updates,
            "condition_data" => array(
                ":id" => $id,
            )

        ));
    }


}