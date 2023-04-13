<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/12/2021
 * Time: 1:06 AM
 */

class PurchaseReturnItem
{
    public $model;
    public $assistant;

    use \App\PurchaseReturnItem\Model\PurchaseReturnItemTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\PurchaseReturnItem\Model\PurchaseReturnItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        $this->assistant->crud->creator("bill_purchase_return_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }

    public function get_return_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseReturnItem\Model\PurchaseReturnItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = bill_purchase_return_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = bill_purchase_return_items.unit_id  
        left join documents as challan_document on challan_document.document_id = bill_purchase_return_items.challan_id 
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = bill_purchase_return_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = bill_purchase_return_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        left join item_batches on item_batches.id = bill_purchase_return_items.batch 
        
        left join bill_purchase_receives on bill_purchase_receives.document_id = bill_purchase_return_items.challan_id 
        
     
        where bill_purchase_return_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("bill_purchase_return_items",$columns,$sql,$data,true);

        $setting_instance = new Setting($this->assistant->crud->connection);
        $setting_instance->update_property();

        $document_item_row_ids = array();
        foreach ($result as $item){
            $document_item_row_ids[] = $item['id'];
        }

        $items_serials = array();
        if ($setting_instance->item_warranty){
            $items_serials = (new PurchaseReturnItemWarrantySerial($this->assistant->crud->connection))->get_multiple_bill_purchase_return_item_warranty_serials($document_item_row_ids);

        }

        foreach ($result as $index => $item){
            $return_document_item = new \App\PurchaseReturnItem\Model\PurchaseReturnItemDocumentView();
            foreach ($item as $key => $value){
                $return_document_item->$key = $value;
            }
            $return_document_item->flat_quantity = $this->assistant->number->amount($return_document_item->flat_quantity);
            $return_document_item->quantity = $this->assistant->number->amount($return_document_item->quantity);
            $return_document_item->rate = $this->assistant->number->amount($return_document_item->rate,2);
            $return_document_item->line_total = $this->assistant->number->amount($return_document_item->line_total,2);

            $return_document_item_property_view = new \App\PurchaseReturnItem\Model\PurchaseReturnItemPropertyView();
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

            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\PurchaseReturnItem\Model\PurchaseReturnItemDocumentView(),$return_document_item),get_object_vars($return_document_item_property_view));

        }
        return $result;

    }

    public function get_purchase_return_items($purchase_document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseReturnItem\Model\PurchaseReturnChangeItemDocumentView());
        $sql = "left join bill_purchase_returns on bill_purchase_returns.document_id = bill_purchase_return_items.document_id 
        left join documents on documents.document_id = bill_purchase_return_items.document_id 
         left join branch_items on branch_items.branch_item_id = bill_purchase_return_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = bill_purchase_return_items.unit_id  
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = bill_purchase_return_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = bill_purchase_return_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        
        where bill_purchase_returns.document_id_of = :document_id and documents.active != :delete";
        $data = array(
            ":document_id" => $purchase_document_id,
            ":delete" => 2,
        );

        $result = $this->assistant->crud->retriever("bill_purchase_return_items",$columns,$sql,$data,true);

        foreach ($result as $index => $item){
            $return_document_item = new \App\PurchaseReturnItem\Model\PurchaseReturnChangeItemDocumentView();
            foreach ($item as $key => $value){
                $return_document_item->$key = $value;
            }
            $return_document_item->time = $this->assistant->time->text_date_time(TIME_FORMAT,$return_document_item->time);

            $return_document_item->flat_quantity = $this->assistant->number->amount($return_document_item->flat_quantity);
            $return_document_item->quantity = $this->assistant->number->amount($return_document_item->quantity);
            $return_document_item->rate = $this->assistant->number->amount($return_document_item->rate,2);
            $return_document_item->line_total = $this->assistant->number->amount($return_document_item->line_total,2);

            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\PurchaseReturnItem\Model\PurchaseReturnChangeItemDocumentView(),$return_document_item));

        }
        return $result;

    }

    public function get_purchase_receive_return_items($purchase_document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\PurchaseReturnItem\Model\PurchaseReturnChangeItemDocumentView());
        $sql = "left join bill_purchase_returns on bill_purchase_returns.document_id = bill_purchase_return_items.document_id 
        left join documents on documents.document_id = bill_purchase_return_items.document_id 
         left join branch_items on branch_items.branch_item_id = bill_purchase_return_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = bill_purchase_return_items.unit_id  
        
        left join documents as challan_document on challan_document.document_id = bill_purchase_return_items.challan_id 
        left join bill_purchase_receives on bill_purchase_receives.document_id = bill_purchase_return_items.challan_id 
        left join bill_purchases on bill_purchase_receives.document_id_of = bill_purchases.document_id  
        
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = bill_purchase_return_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = bill_purchase_return_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        
        where bill_purchases.document_id = :document_id and documents.active != :delete";
        $data = array(
            ":document_id" => $purchase_document_id,
            ":delete" => 2,
        );

        $result = $this->assistant->crud->retriever("bill_purchase_return_items",$columns,$sql,$data,true);

        foreach ($result as $index => $item){
            $return_document_item = new \App\PurchaseReturnItem\Model\PurchaseReturnChangeItemDocumentView();
            foreach ($item as $key => $value){
                $return_document_item->$key = $value;
            }
            $return_document_item->time = $this->assistant->time->text_date_time(TIME_FORMAT,$return_document_item->time);

            $return_document_item->flat_quantity = $this->assistant->number->amount($return_document_item->flat_quantity);
            $return_document_item->quantity = $this->assistant->number->amount($return_document_item->quantity);
            $return_document_item->rate = $this->assistant->number->amount($return_document_item->rate,2);
            $return_document_item->line_total = $this->assistant->number->amount($return_document_item->line_total,2);

            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\PurchaseReturnItem\Model\PurchaseReturnChangeItemDocumentView(),$return_document_item));

        }
        return $result;

    }


}