<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class FooterSectionItem
{
    public $model;
    public $assistant;

    use \App\FooterSectionItem\Model\FooterSectionItemTrait;
    public function __construct($connection = null)
    {

        $this->model = new App\FooterSectionItem\Model\FooterSectionItem();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_footer_section_items($footer_section_id){
        $columns = $this->assistant->crud->columns_by_model(new App\FooterSectionItem\Model\FooterSectionItemListView());
        $sql = "left join dynamic_pages on dynamic_pages.id = footer_section_items.link 
        where footer_section_items.footer_section_id = :footer_section_id and footer_section_items.active != :delete
        order by footer_section_items.priority asc";
        $data = array(
            ":footer_section_id" => $footer_section_id,
            ":delete" => 2,
        );
        $result = $this->assistant->crud->retriever("footer_section_items",$columns,$sql,$data,true);

        return $result;
    }

    public function delete_footer_section_items($footer_section_id){
        return $this->assistant->crud->deleter("footer_section_items","where footer_section_id = :footer_section_id",array(
            ":footer_section_id" => $footer_section_id
        ));
    }


    public function create(){
        $save = $this->assistant->crud->creator("footer_section_items",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return $save;
    }

}