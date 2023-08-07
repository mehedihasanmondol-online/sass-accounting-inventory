<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 5:15 PM
 */

class MonitoringArea
{
    public $model;
    public $assistant;

    use \App\MonitoringArea\Model\MonitoringAreaTrait;

    public $assigned = 0;
    public $parent_name = '';

    public function __construct($connection = null)
    {

        $this->model = new App\MonitoringArea\Model\MonitoringArea();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\MonitoringArea\Model\MonitoringAreaView());
        $sql = "left join monitoring_areas as parent_area on parent_area.id = monitoring_areas.parent 
        where monitoring_areas.id = :id";
        $data = array(
            ":id" => $id,
        );
        $result = $this->assistant->crud->retriever("monitoring_areas",$columns,$sql,$data);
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

    public function update_properties_by_monitoring_area($name,$type,$parent){
        $columns = $this->assistant->crud->columns_by_model(new App\MonitoringArea\Model\MonitoringAreaView());
        $sql = "left join monitoring_areas as parent_area on parent_area.id = monitoring_areas.parent 
        where monitoring_areas.type = :type and monitoring_areas.name = :name and monitoring_areas.parent = :parent and monitoring_areas.active != :delete";
        $data = array(
            ":type" => $type,
            ":name" => $name,
            ":parent" => $parent,
            ":delete" => 2,
        );
        $result = $this->assistant->crud->retriever("monitoring_areas",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
            $this->type = $type;
            $this->name = $name;
            $this->parent = $parent;
        }
        return true;

    }

    public function get_monitoring_area(){
        return $this->assistant->crud->object_vars_by_model(new App\MonitoringArea\Model\MonitoringAreaView(),$this);
    }

    public function create(){
        $this->active = 1;
        $result = $this->assistant->crud->creator("monitoring_areas",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $result;
    }



    public function add_multiple($names,$type,$parent){
        $debugger = new Debugger();
        try{
            $inserted_ids = array();
            new MysqlTransaction(function ($transaction) use(&$debugger,$names,$type,$parent,&$inserted_ids){
                $name_instance = new MonitoringArea($this->assistant->crud->connection);
                $time = $this->assistant->time->current_time_stamp();
                foreach ($names as $name){
                    $name_instance->name = $name;
                    $name_instance->parent = $parent;
                    $name_instance->type = $type;
                    $name_instance->time = $time;
                    $name_instance->active = 1;

                    $name_instance->update_properties_by_monitoring_area($name,$type,$parent);
                    $name_instance->assign();
                }

                $transaction->status = 1;
            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

            $debugger->data = $this->get_list_by_monitoring_areas($names,$type,$parent);
            if ($debugger->data){
                $debugger->status = 1;
            }
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }


        return $debugger;
    }

    public function add($name,$type,$parent){
        $debugger = new Debugger();
        try{
            $this->update_properties_by_monitoring_area($name,$type,$parent);
            if ($this->assigned){
                $debugger->add_message('Already exist');
            }
            else{
                $this->type = $type;
                $this->name = $name;
                $this->parent = $parent;
                $this->create();
                $debugger->data = $this->get_monitoring_area();
                if ($this->id){
                    $debugger->status = 1;
                    $debugger->add_message('Area added');
                }
            }
        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        return $debugger;
    }


    public function update(){
        $sql = "where id=:id";
        return $this->assistant->crud->modifier("monitoring_areas",$sql,array(
            'updates' => array(
                "MonitoringArea" => $this->MonitoringArea
            ),
            "condition_data" => array(
                ":id" => $this->id,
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

    public function get_monitoring_areas($type="",$parent=""){
        $debugger_instance = new Debugger();
        $columns = $this->assistant->crud->columns_by_model(new App\MonitoringArea\Model\MonitoringAreaListView());
        $sql = "left join monitoring_areas as parent_area on parent_area.id = monitoring_areas.parent 
         where monitoring_areas.active=:active ";
        $data = array(
            ":active" => 1
        );
        if ($type){
            $sql .= " and monitoring_areas.type = :type ";
            $data[':type'] = $type;
        }
        if ($parent){
            $sql .= " and monitoring_areas.parent = :parent ";
            $data[':parent'] = $parent;
        }

        $debugger_instance->data = $this->assistant->crud->retriever("monitoring_areas",$columns,$sql,$data,true);

        if ($type == "continent" and !$parent and !$debugger_instance->data){
            $debugger_instance->data = array(
                array(
                    "name" => "World",
                    "id" => 0,
                    "type" => $type,
                    "parent" => '',
                    "parent_name" => 'World',
                )
            );
        }

        $debugger_instance->status = 1;
        return $debugger_instance;
    }

    public function get_monitoring_permission_areas($type="",$parent="",$include_user_id=''){
        $debugger_instance = new Debugger();
        $columns = $this->assistant->crud->columns_by_model(new App\MonitoringArea\Model\MonitoringAreaListView());
        $sql = "left join monitoring_areas as parent_area on parent_area.id = monitoring_areas.parent 
        left join authority_user_areas on authority_user_areas.area_id = monitoring_areas.id 
         where monitoring_areas.active=:active ";
        $data = array(
            ":active" => 1
        );
        if ($type){
            $sql .= " and monitoring_areas.type = :type ";
            $data[':type'] = $type;
        }

        if ($parent){
            $sql .= " and monitoring_areas.parent = :parent ";
            $data[':parent'] = $parent;
        }
        if ($include_user_id){
            $sql .= " and (authority_user_areas.id is null or authority_user_areas.user_id = :user_id ) ";
            $data[':user_id'] = $include_user_id;
        }
        else{
            $sql .= " and (authority_user_areas.id is null) ";
        }
        $sql .= " group by monitoring_areas.id ";

        $debugger_instance->data = $this->assistant->crud->retriever("monitoring_areas",$columns,$sql,$data,true);

        if ($type == "continent" and !$parent and !$debugger_instance->data){
            $debugger_instance->data = array(
                array(
                    "name" => "World",
                    "id" => 0,
                    "type" => $type,
                    "parent" => '',
                    "parent_name" => 'World',
                )
            );
        }

        $debugger_instance->status = 1;
        return $debugger_instance;
    }

    public function get_list_by_monitoring_areas($names,$type,$parent=''){
        $join_monitoring_areas = $this->assistant->crud->sql_in_maker($names);
        $columns = $this->assistant->crud->columns_by_model(new App\MonitoringArea\Model\MonitoringAreaListView());
        $sql = " where active=:active and name in($join_monitoring_areas) and type = :type";
        $data = array(
            ":active" => 1,
            ":type" => $type
        );
        if ($parent){
            $sql .= " and parent = :parent ";
            $data[':parent'] = $parent;
        }
        return $this->assistant->crud->retriever("monitoring_areas",$columns,$sql,$data,true);
    }

    public function get_list_by_monitoring_area_ids($name_ids){
        $join_monitoring_areas = $this->assistant->crud->sql_in_maker($name_ids);
        $columns = $this->assistant->crud->columns_by_model(new App\MonitoringArea\Model\MonitoringAreaListView());
        $sql = " where active!=:active and id in($join_monitoring_areas)";
        $data = array(
            ":active" => 2,
        );
        return $this->assistant->crud->retriever("monitoring_areas",$columns,$sql,$data,true);
    }




}