<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 9:39 AM
 */

class SaleDraftService
{
    public $model;
    public $assistant;

    use \App\SaleService\Model\SaleServiceTrait;
    public function __construct($connection = null)
    {
        $this->model = new App\SaleDraftService\Model\SaleDraftService();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("invoice_draft_sale_services",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_draft_sale_services($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleDraftService\Model\SaleDraftCopyServiceView());
        $sql = " 
        where invoice_draft_sale_services.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("invoice_draft_sale_services",$columns,$sql,$data,true);
        foreach ($result as $index => $item) {
            $sale_draft_document_service = new \App\SaleDraftService\Model\SaleDraftCopyServiceView();
            foreach ($item as $key => $value) {
                $sale_draft_document_service->$key = $value;
            }

            $sale_draft_document_service->cost = $this->assistant->number->amount($sale_draft_document_service->cost);

            $result[$index] = $this->assistant->crud->object_vars_by_model(new \App\SaleDraftService\Model\SaleDraftCopyServiceView(),$sale_draft_document_service);
        }
        return $result;
    }

    public function remove_draft_sale_services($document_id){
        return $this->assistant->crud->deleter("invoice_draft_sale_services","where document_id = :document_id",array(
            ":document_id" => $document_id
        ));
    }

}