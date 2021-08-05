<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/2/2021
 * Time: 1:02 PM
 */

class SupportImage
{
    public $model;
    public $assistant;

    use \Record\SupportImage\Model\SupportImageTrait;

    public function __construct($connection=null)
    {
        $this->model = new Record\SupportImage\Model\SupportImage();
        $this->assistant = new CommonAssistant($connection);
    }

    public function create(){
        $this->assistant->crud->creator("support_images",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return true;
    }
    public function get_images($support_id){
        $columns = $this->assistant->crud->columns_by_model(new Record\SupportImage\Model\SupportImageView());
        $sql = "where support_images.support_id = :support_id";
        $data = array(
            ":support_id" => $support_id,
        );

        return $this->assistant->crud->retriever("support_images",$columns,$sql,$data,true);
    }
}