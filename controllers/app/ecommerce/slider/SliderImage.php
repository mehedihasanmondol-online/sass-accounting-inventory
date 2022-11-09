<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class SliderImage
{
    public $model;
    public $assistant;

    use \App\SliderImage\Model\SliderImageTrait;
    public function __construct($connection = null)
    {

        $this->model = new App\SliderImage\Model\SliderImage();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_slider_images($slider_id){
        $columns = $this->assistant->crud->columns_by_model(new App\SliderImage\Model\SliderImageListView());
        $sql = "
        where slider_images.slider_id = :slider_id and slider_images.active != :delete 
        order by slider_images.priority asc";
        $data = array(
            ":slider_id" => $slider_id,
            ":delete" => 2,
        );
        $result = $this->assistant->crud->retriever("slider_images",$columns,$sql,$data,true);

        return $result;
    }

    public function delete_sliders($slider_id){
        return $this->assistant->crud->deleter("slider_images","where slider_id = :slider_id",array(
            ":slider_id" => $slider_id
        ));
    }


    public function create(){
        $save = $this->assistant->crud->creator("slider_images",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return $save;
    }


}