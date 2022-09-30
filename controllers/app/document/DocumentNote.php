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

    public function get_notes($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $start_date = $requirement['start_date'] ?? '';
        $end_date = $requirement['end_date'] ?? '';
        $branch_id = $requirement['branch_id'] ?? '';
        $status_type = $requirement['status_type'] ?? '';
        $document_type_id = $requirement['document_type_id'] ?? '';
        $document_type_option_id = $requirement['document_type_option_id'] ?? '';


        $columns = $this->assistant->crud->columns_by_model(new \System\DocumentNote\Model\DocumentNoteReportView());
        $sql = " left join documents on documents.document_id = document_notes.document_id 
        where  documents.active != :delete ";
        $data = array(
            ":delete" => 2,
        );

        if ($start_date){
            $sql .= " and DATE(documents.time)>=:start_date ";
            $data[':start_date'] = $start_date;

        }

        if ($end_date){
            $sql .= " and DATE(documents.time)<=:end_date ";
            $data[':end_date'] = $end_date;

        }

        if ($branch_id){
            $sql .= " and documents.branch_id = :branch_id ";
            $data[':branch_id'] = $branch_id;

        }

        if ($document_type_id){
            $sql .= " and documents.type = :type ";
            $data[':type'] = $document_type_id;

        }

        if ($document_type_option_id){
            $sql .= " and documents.type_option = :type_option ";
            $data[':type_option'] = $document_type_option_id;

        }

        $sql .= " order by documents.time desc ";

        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("document_notes",$columns,$sql,$data,true);
        $document_types = (new DocumentType($this->assistant->crud->connection))->document_types;
        $array_instance = new ArrayAction();
        foreach ($debugger->data as $index => $item){
            $type_label = "";
            $type_option_label = "";
            $document_type = $array_instance->query_in_array($document_types,array(
                "id" => $item['type']
            ));
            if ($document_type){
                $type_label = $document_type['label'];
                $option = $array_instance->query_in_array($document_type['options'],array(
                    "id" => $item['type_option']
                ));
                if ($option){
                    $type_option_label = $option['label'];
                }
            }
            $debugger->data[$index]['type'] = $type_label;
            $debugger->data[$index]['type_option'] = $type_option_label;
            $debugger->data[$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
        }

        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        return $debugger;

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