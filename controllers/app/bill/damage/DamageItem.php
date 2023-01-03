<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/13/2021
 * Time: 9:52 PM
 */

class DamageItem
{
    public $model;
    public $assistant;

    use \App\DamageItem\Model\DamageItemTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\DamageItem\Model\DamageItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("bill_damage_out_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_damage_items($document_id){

        $columns = $this->assistant->crud->columns_by_model(new App\DamageItem\Model\DamageItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = bill_damage_out_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = bill_damage_out_items.unit_id  
        left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id 
        left join documents on documents.document_id = bill_damage_out_items.document_id 
        
        left join branch_item_sizes on branch_item_sizes.branch_item_size_id = bill_damage_out_items.branch_item_size_id 
        left join item_sizes on item_sizes.id = branch_item_sizes.item_size_id 
        left join tags as size_tag on size_tag.id = item_sizes.size_id 
        
        left join branch_item_inventory_types on branch_item_inventory_types.branch_item_inventory_type_id = bill_damage_out_items.branch_item_inventory_type_id 
        left join item_inventory_types on item_inventory_types.id = branch_item_inventory_types.item_inventory_type_id 
        left join tags as inventory_type_tag on inventory_type_tag.id = item_inventory_types.inventory_type_id 
        
        left join item_batches on item_batches.id = bill_damage_out_items.batch 
        left join item_warranty_serials on item_warranty_serials.id = bill_damage_out_items.warranty_serial 
        
        where bill_damage_out_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("bill_damage_out_items",$columns,$sql,$data,true);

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
            $items_serials = (new DamageItemWarrantySerial($this->assistant->crud->connection))->get_multiple_bill_damage_out_item_warranty_serials($document_item_row_ids);


        }

        $array_instance = new ArrayAction();

        foreach ($result as $index => $item){
            $damage_document_item = new \App\DamageItem\Model\DamageItemDocumentView();
            foreach ($item as $key => $value){
                $damage_document_item->$key = $value;
            }
            $damage_document_item->flat_quantity = $this->assistant->number->amount($damage_document_item->flat_quantity);
            $damage_document_item->quantity = $this->assistant->number->amount($damage_document_item->quantity);

            $damage_document_item->rate = $this->assistant->number->amount($damage_document_item->rate,2);
            $damage_document_item->line_total = $this->assistant->number->amount($damage_document_item->line_total,2);

            $damage_item_custom_view = new \App\DamageItem\Model\DamageItemPropertyView();
            if ($setting_instance->item_warranty and $item['warranty_switch']) {
                ///// serials name generate
                $serial_names = array();
                $filter_serials = $array_instance->query_in_array($items_serials,array("document_item_row_id" => $item['id']),true);
                foreach ($filter_serials as $serial_item){
                    $warranty_serials[] = $serial_item['warranty_serial'];
                    $serial_names[] = $serial_item['warranty_serial_name'];

                }

                $damage_item_custom_view->warranty_serial_name = join(", ",$serial_names);
            }


            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\DamageItem\Model\DamageItemDocumentView(),$damage_document_item),get_object_vars($damage_item_custom_view));

        }
        return $result;

    }
}