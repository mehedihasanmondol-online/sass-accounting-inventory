<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/2/2021
 * Time: 1:23 PM
 */

class SaleService
{
    public $model;
    public $assistant;

    use \App\SaleService\Model\SaleServiceTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\SaleService\Model\SaleService();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\SaleService\Model\SaleServiceView());
        $sql = "
        where invoice_sale_services.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );

        $result = $this->assistant->crud->retriever("invoice_sale_services",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function create(){
        return $this->assistant->crud->creator("invoice_sale_services",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_copy_sale_services($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleService\Model\SaleServiceCopyView());
        $sql = " 
        where invoice_sale_services.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        return $result = $this->assistant->crud->retriever("invoice_sale_services",$columns,$sql,$data,true);
    }

    public function get_sale_services($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SaleService\Model\SaleServiceDocumentView());
        $sql = " left join services on services.id = invoice_sale_services.service_id 
        
        where invoice_sale_services.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("invoice_sale_services",$columns,$sql,$data,true);

        foreach ($result as $index => $item){
            $result[$index]['cost'] = $this->assistant->number->amount($item['cost'],2);

        }
        return $result;

    }


}