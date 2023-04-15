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

    public function update_delivered_quantity($quantity,$document_id,$branch_item_id,$branch_item_size_id,$branch_item_inventory_type_id,$batch,$warranty_serial){

        return $this->assistant->crud->modifier("bill_receive_items","where 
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

}