<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 1:29 PM
 */

class DocumentNote
{
    public $model;
    public $assistant;

    use \System\DocumentNote\Model\DocumentNoteTrait;

    public $assigned = 0;

    public function __construct($connection = null)
    {

        $this->model = new System\DocumentNote\Model\DocumentNote();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($document_id){
        $columns = $this->assistant->crud->columns_by_model(new System\DocumentNote\Model\DocumentNoteView());
        $sql = "where document_id = :document_id ";
        $data = array(
            ":document_id" => $document_id
        );
        $result = $this->assistant->crud->retriever("document_notes",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
            $this->document_id = $document_id;

        }
        return true;

    }


    public function create(){
        return $this->assistant->crud->creator("document_notes",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function update(){
        $sql = "where document_id=:document_id";
        return $this->assistant->crud->modifier("document_notes",$sql,array(
            'updates' => array(
                "note" => $this->note,
                "issue_date" => $this->issue_date,
            ),
            "condition_data" => array(
                ":document_id" => $this->document_id,
            )
        ));
    }

    public function assign(){
        $result = false;
        if ($this->assigned){
            $result = $this->update();
        }
        else{
            $result = $this->create();
        }
        return $result;
    }
    public function save_note($document_id,$issue_date,$note){
        if ($note){
            $this->update_properties($document_id);
            if ($issue_date != "0000-00-00" and $issue_date){
                $this->issue_date = $issue_date;
            }

            $this->note = $note;
            $this->assign();
        }

    }
}