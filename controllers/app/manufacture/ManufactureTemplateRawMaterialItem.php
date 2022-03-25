<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 9:39 AM
 */

class ManufactureTemplateRawMaterialItem
{
    public $model;
    public $assistant;

    use \App\ManufactureTemplateRawMaterial\Model\ManufactureTemplateRawMaterialTrait;
    public function __construct($connection = null)
    {
        $this->model = new App\ManufactureTemplateRawMaterial\Model\ManufactureTemplateRawMaterial();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("manufacture_template_raw_materials",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_manufacture_template_raw_materials($template_row_id){
        $columns = $this->assistant->crud->columns_by_model(new App\ManufactureTemplateRawMaterial\Model\ManufactureTemplateRawMaterialView());
        $sql = " 
        where manufacture_template_raw_materials.template_row_id = :template_row_id";
        $data = array(
            ":template_row_id" => $template_row_id,
        );

        return $this->assistant->crud->retriever("manufacture_template_raw_materials",$columns,$sql,$data,true);

    }

    public function remove_manufacture_template_raw_materials($template_row_id){
        return $this->assistant->crud->deleter("invoice_manufacture_template_raw_materials","where template_row_id = :template_row_id",array(
            ":template_row_id" => $template_row_id
        ));
    }

}