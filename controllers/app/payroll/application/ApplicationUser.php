<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 2:36 PM
 */

class ApplicationUser
{
    public $model;
    public $assistant;

    use \App\ApplicationUser\Model\ApplicationUserTrait;

    public function __construct($connection = null)
    {
        $this->model = new App\ApplicationUser\Model\ApplicationUser();
        $this->assistant = new CommonAssistant($connection);

    }

    public function create(){
        return $this->assistant->crud->creator("application_users",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function get_application_users($document_id){
        $columns = $this->assistant->crud->columns_by_model(new App\ApplicationUser\Model\ApplicationUserDocumentView());
        $sql = "left join admins on admins.user_id = application_users.user_id 
        left join profiles on profiles.user_id = admins.user_id 
        left join tags as admin_designation_tag on admin_designation_tag.id = admins.designation 
        
        where application_users.document_id = :document_id";
        $data = array(
            ":document_id" => $document_id,
        );
        $result = $this->assistant->crud->retriever("application_users",$columns,$sql,$data,true);

        foreach ($result as $index => $item){
            $damage_document_item = new \App\ApplicationUser\Model\ApplicationUserDocumentView();
            foreach ($item as $key => $value){
                $damage_document_item->$key = $value;
            }
            $result[$index] = array_merge($this->assistant->crud->object_vars_by_model(new \App\ApplicationUser\Model\ApplicationUserDocumentView(),$damage_document_item));

        }
        return $result;

    }

    public function is_exist($start_date,$end_date,$institute_id,$exclude_document_id=null,$user_ids = array(),$document_type_option_id=null){
        $exist = false;
        $columns = $this->assistant->crud->columns_by_model(new App\ApplicationUser\Model\ApplicationUserExistView());
        $sql = "left join applications on application_users.document_id = applications.document_id 
        left join documents on documents.document_id = applications.document_id 
        left join admins on admins.user_id = application_users.user_id 
        left join profiles on profiles.user_id = admins.user_id 
        where applications.start_date >= :start_date
        and applications.end_date <= :end_date and documents.active != :delete  and applications.active != :canceled 
        and applications.institute_id = :institute_id 
        ";

        $data = array(
            ":start_date" => $start_date,
            ":end_date" => $end_date,
            ":institute_id" => $institute_id,
            ":delete" => 2,
            ":canceled" => 2,
        );
        if ($exclude_document_id){
            $sql .= " and application_users.document_id != :document_id ";
            $data[':document_id'] = $exclude_document_id;
        }

        if ($user_ids){
            $join_user_ids = $this->assistant->crud->sql_in_maker($user_ids);
            $sql .= " and application_users.user_id in ($join_user_ids) ";
        }

        if ($document_type_option_id){
            $sql .= " and documents.type_option = :type_option ";
            $data[':type_option'] = $document_type_option_id;
        }


        $result = $this->assistant->crud->retriever("application_users",$columns,$sql,$data,true);

        $messages = array();
        foreach ($result as $item){
            $messages[] = ($item['document_type_option_id'] == 1 ? 'Leave ' : 'Training ')
            .$item['name']."( ".$item['mobile'].") - ".$item['start_date']." to ".$item['end_date'].' exist <br> ';
        }
        if ($messages){
            throw new Exception(join("",$messages));
        }


        if ($result){
            $exist = true;
        }

        return $exist;

    }

    public function clear_users($document_id){
        
        $sql = "where document_id = :document_id ";
        return $this->assistant->crud->deleter("application_users",$sql,array(
            ":document_id" => $document_id
        ));

    }


}