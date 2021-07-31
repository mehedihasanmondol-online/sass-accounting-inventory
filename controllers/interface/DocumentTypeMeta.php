<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 12:28 PM
 */

trait DocumentTypeMetaTrait
{
    public $name = "";
    public $id = 0;
    public $options = array();

    public function set_meta($name,$id)
    {
        $this->name = $name;
        $this->id = $id;
    }

    public function add_option($name,$id,$options=array()){

         $option = array(
            "name" => $name,
            "id" => $id,
            "options" => $options,
         );


        $this->options[] = $option;
    }
    public function get_meta(){
        return get_object_vars($this);
    }
}
trait DocumentElementMetaTrait{
    use DocumentTypeMetaTrait;
    public $account_selection_type = "single";

    public function add_element($name,$id,$accounts_selection_type){

        $option = array(
            "name" => $name,
            "id" => $id,
            "accounts_selection_type" => $accounts_selection_type,
        );


        $this->options[] = $option;
    }

}


interface DocumentTypeMeta{
    public function __construct();

    function set_document_meta($name,$id);
    function add_document_option($name,$id,$options=array());
}

class DocumentTypeOptionMetaCreator{
    public $id = "";
    public $name = "";
    public $parent_id = "";
    public function __construct($name,$id,$parent_id)
    {
        $this->id = $id;
        $this->name = $name;
        $this->parent_id = $parent_id;
    }

    public function get_meta(){
        return get_object_vars($this);
    }

}

class DocumentElementMetaCreator{
    public $id = "";
    public $name = "";
    public $parent_id = "";
    public $grand_parent_id = "";
    public function __construct($name,$id,$parent_id,$grand_parent_id)
    {
        $this->id = $id;
        $this->name = $name;
        $this->parent_id = $parent_id;
        $this->grand_parent_id = $grand_parent_id;
    }

    public function get_meta(){
        return get_object_vars($this);
    }

}

