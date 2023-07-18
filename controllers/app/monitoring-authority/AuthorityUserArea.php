<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 5:15 PM
 */

class AuthorityUserArea
{
    public $model;
    public $assistant;

    use \App\AuthorityUserArea\Model\AuthorityUserAreaTrait;

    public $assigned = 0;

    public function __construct($connection = null)
    {

        $this->model = new App\AuthorityUserArea\Model\AuthorityUserArea();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\AuthorityUserArea\Model\AuthorityUserAreaView());
        $sql = "where id = :id";
        $data = array(
            ":id" => $id,
        );
        $result = $this->assistant->crud->retriever("authority_user_areas",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
        }
        return true;

    }


    public function is_exist($area_id,$parent_id,$user_id=''){
        $sql = " where area_id = :area_id and parent_id = :parent_id  ";

        $sql_data = array(
            ":area_id" => $area_id,
            ":parent_id" => $parent_id,
        );
        /// editable is true area will be with not self user id
        if ($user_id){
            $sql .= " and user_id != :user_id";
            $sql_data[":user_id"] = $user_id;
        }
        if (!$area_id){
            return false;
        }
        return $this->assistant->crud->retriever("authority_user_areas","user_id",$sql,$sql_data);

    }
    public function get_monitoring_area(){
        return $this->assistant->crud->object_vars_by_model(new App\AuthorityUserArea\Model\AuthorityUserAreaView(),$this);
    }

    public function create(){
        $result = $this->assistant->crud->creator("authority_user_areas",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $result;
    }

    public function clear_permissions($user_id){
        $sql = "where user_id = :user_id ";
        return $this->assistant->crud->deleter("authority_user_areas",$sql,array(
            ":user_id" => $user_id
        ));

    }

    public function get_permissions($user_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\AuthorityUserArea\Model\AuthorityUserAreaListView());
        $sql = "left join monitoring_areas on monitoring_areas.id = authority_user_areas.area_id 
        left join monitoring_areas as parent_area on parent_area.id = authority_user_areas.parent_id 
        where authority_user_areas.user_id = :user_id ";
        $data = array(
            ":user_id" => $user_id,
        );
        return $this->assistant->crud->retriever("authority_user_areas",$columns,$sql,$data,true);


    }

    public function authority_user_areas($parent_area_id){
        $columns = $this->assistant->crud->columns_by_model(new \App\AuthorityUserArea\Model\AuthorityUserAreaView());
        $sql = "
        where authority_user_areas.parent_id = :parent_id ";
        $data = array(
            ":parent_id" => $parent_area_id,
        );
        return $this->assistant->crud->retriever("authority_user_areas",$columns,$sql,$data,true);


    }

    public function permission_area_ids_under_parent_area($parent_area_id){
        $my_area_ids = array();
        foreach ($this->authority_user_areas($parent_area_id) as $permission){
            $my_area_ids[] = $permission['area_id'];
            $my_area_ids = array_merge($my_area_ids,$this->permission_area_ids_under_parent_area($permission['area_id']));

        }

        return $my_area_ids;
    }

    public function monitoring_area_ids_under_me($user_id){
        $my_area_ids = array();
        foreach ($this->get_permissions($user_id) as $permission){
            $my_area_ids[] = $permission['area_id'];
            $my_area_ids = array_merge($my_area_ids,$this->permission_area_ids_under_parent_area($permission['area_id']));

        }
        return $my_area_ids;
    }








    public function permission_user_ids_under_parent_area($parent_area_id){
        $my_area_ids = array();
        foreach ($this->authority_user_areas($parent_area_id) as $permission){
            $my_area_ids[] = $permission['user_id'];
            $my_area_ids = array_merge($my_area_ids,$this->permission_user_ids_under_parent_area($permission['area_id']));

        }

        return $my_area_ids;
    }

    public function monitoring_user_ids_under_me($user_id){
        $my_area_ids = array();
        foreach ($this->get_permissions($user_id) as $permission){
            $my_area_ids[] = $permission['user_id'];
            $my_area_ids = array_merge($my_area_ids,$this->permission_user_ids_under_parent_area($permission['area_id']));

        }
        return $my_area_ids;
    }



}