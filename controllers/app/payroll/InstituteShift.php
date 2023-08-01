<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 1:29 PM
 */

class InstituteShift
{
    public $model;
    public $assistant;

    use \App\InstituteShift\Model\InstituteShiftTrait;

    public $assigned = 0;

    public function __construct($connection = null)
    {

        $this->model = new App\InstituteShift\Model\InstituteShift();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_institute_shifts($institute_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\InstituteShift\Model\InstituteShiftView());
        $sql = "left join shifts on shifts.id = institute_shifts.shift_id 
        where institute_shifts.institute_id = :institute_id  ";
        $data = array(
            ":institute_id" => $institute_id
        );

        $list = $this->assistant->crud->retriever("institute_shifts",$columns,$sql,$data,true);
        return $list;

    }



    public function clear_institute_shifts($institute_id){
        $sql = "where  institute_id = :institute_id ";
        return $this->assistant->crud->deleter("institute_shifts",$sql,array(
            ":institute_id" => $institute_id
        ));

    }

    public function create(){
       return $this->assistant->crud->creator("institute_shifts",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

}