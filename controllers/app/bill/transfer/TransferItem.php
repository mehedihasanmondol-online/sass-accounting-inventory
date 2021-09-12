<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/12/2021
 * Time: 2:04 PM
 */

class TransferItem
{
    public $model;
    public $assistant;

    use \App\TransferItem\Model\TransferItemTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\TransferItem\Model\TransferItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("bill_transfer_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_transfer_items($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\TransferItem\Model\TransferItemDocumentView());
        $sql = " left join branch_items on branch_items.branch_item_id = bill_transfer_items.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        left join tags as brand_tag on brand_tag.id = items.brand_id 
        left join item_units on item_units.id = bill_transfer_items.unit_id  
        left join item_units as default_unit_info on default_unit_info.id = items.default_unit_id 
        left join documents on documents.document_id = bill_transfer_items.document_id 
        where bill_transfer_items.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("bill_transfer_items",$columns,$sql,$data,true);

        $item_ids = array();

        foreach ($result as $item){
            $item_ids[] = $item['item_id'];
        }

        foreach ($result as $index => $item){
            $transfer_document_item = new \App\TransferItem\Model\TransferItemDocumentView();
            foreach ($item as $key => $value){
                $transfer_document_item->$key = $value;
            }
            $transfer_document_item->flat_quantity = $this->assistant->number->amount($transfer_document_item->flat_quantity);
            $transfer_document_item->quantity = $this->assistant->number->amount($transfer_document_item->quantity);

            $transfer_document_item->rate = $this->assistant->number->amount($transfer_document_item->rate,2);
            $transfer_document_item->line_total = $this->assistant->number->amount($transfer_document_item->line_total,2);
            $transfer_document_item->grand_line_total = $this->assistant->number->amount($transfer_document_item->grand_line_total,2);


            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\TransferItem\Model\TransferItemDocumentView(),$transfer_document_item));

        }
        return $result;

    }

}