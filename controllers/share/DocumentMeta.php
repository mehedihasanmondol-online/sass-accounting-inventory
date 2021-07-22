<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/20/2021
 * Time: 12:28 PM
 */

trait DocumentMetaTrait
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

interface DocumentMeta{
    public function __construct();

    function set_document_meta($name,$id);
    function add_document_option($name,$id,$options=array());
}

class DocumentMetaCreator{
    use DocumentMetaTrait;
    public function __construct($name,$id,$options=array())
    {
        $this->set_meta($name,$id);
    }
}
