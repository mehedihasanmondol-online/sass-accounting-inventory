<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/9/2021
 * Time: 8:45 AM
 */

class AboutPageTeam
{
    public $model;
    public $assistant;

    public $designation_id = 0;

    use \System\AboutPageTeam\Model\AboutPageTeamTrait;

    public function __construct($connection = null)
    {

        $this->model = new System\AboutPageTeam\Model\AboutPageTeam();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new System\AboutPageTeam\Model\AboutPageTeamView());
        $sql = "left join tags on tags.id = teams.designation 
        where teams.id = :id ";
        $data = array(
            ":id" => $id,
        );
        $result = $this->assistant->crud->retriever("teams",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }
    public function get_team(){
        return $this->assistant->crud->object_vars_by_model(new \System\AboutPageTeam\Model\AboutPageTeamView(),$this);
    }

    public function get_teams(){
        $columns = $this->assistant->crud->columns_by_model(new \System\AboutPageTeam\Model\AboutPageTeamView());
        $sql = "left join tags on tags.id = teams.designation 
        where teams.active != :delete";
        $data = array(
            ":delete" => 2,
        );
        return $this->assistant->crud->retriever("teams",$columns,$sql,$data,true);


    }
    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'image' => 'array',
            'image.name' => 'required',
            'name' => 'required',
            'designation' => 'required',
            'mobile' => 'required',
            'display_field' => 'required',
        ];

        $rules = array_merge($rules,$update_rules);

        if (isset($_REQUEST['id'])){
            unset($rules['image.name']);
        }

        $validation = $validation_instance->validate($rules);
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function form_data_collection(){
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->email = $_REQUEST['email'] ?? $this->email;
        $this->designation = $_REQUEST['designation'] ?? $this->designation;
        $this->description = $_REQUEST['description'] ?? $this->description;
        $this->mobile = $_REQUEST['mobile'] ?? $this->mobile;
        $this->display_field = $_REQUEST['display_field'] ?? $this->display_field;
        $this->time = $this->assistant->time->current_time_stamp();

        $this->designation_id = $this->designation;
        $this->active = 1;
        return true;
    }
    public function save_images(){
        $debugger = new Debugger();
        $file_instance = new FileAction();

        //upload profile image
        $upload_profile_image = $file_instance->image_uploader("image","team profile");
        if ($upload_profile_image->status){
            $upload_data = $upload_profile_image->data;
            $this->image = $upload_data['file_path'];
        }
        else{
            $debugger->merge_issues_from_other($upload_profile_image);
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;
    }

    public function is_name_exist(){
        $sql = " where name = :name and active != :active ";

        $sql_data = array(
            ":name" => $this->name,
            ":active" => 2,
        );

        /// editable is true name will be with not self user id
        if ($this->id){
            $sql .= " and id != :id";
            $sql_data[":id"] = $this->id;
        }
        return $this->assistant->crud->retriever("teams","id",$sql,$sql_data);

    }

    public function create(){
        return $this->assistant->crud->creator("teams",$this->assistant->crud->prepare_insert_data($this->model,$this));
    }

    public function add(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }
            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            /// name duplicate  কিনা চেক করে নিতে হবে। // step 3
            if ($this->is_name_exist()){
                $debugger_instance->add_message("Name already exist");
            }

            $save_image = $this->save_images();
            if (!$save_image->status){
                $debugger_instance->merge_issues_from_other($save_image);
            }


            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //save
                $this->create();
                $this->id = $this->assistant->crud->last_insert_id();

                $debugger_instance->add_property('id',$this->id);


                if (!$debugger_instance->issue_found()){
                    $debugger_instance->data = $this->get_team();
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }

    public function update(){
        $debugger_instance = new Debugger();
        try{
            //প্রথমে  validation করতে হবে। step 1
            $validation_result = $this->form_data_validation();
            if (!$validation_result->status){
                $debugger_instance->merge_issues_from_other($validation_result);
                return $debugger_instance;
            }

            // যেহেতু edit request তাই Form data এর মধ্যে user_id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['id'] ?? $this->id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            /// name duplicate  কিনা চেক করে নিতে হবে। // step 3
            if ($this->is_name_exist()){
                $debugger_instance->add_message("Name already exist");
            }

            $save_image = $this->save_images();
            if (!$save_image->status){
                $debugger_instance->merge_issues_from_other($save_image);
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //update vendor
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("teams",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));

                $debugger_instance->add_property('id',$this->id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->data = $this->get_team();
                    $debugger_instance->status = 1;
                    $transaction->status = 1;
                }

            },function ($transaction) use(&$debugger_instance){/// on error call back
                $debugger_instance->add_error($transaction->error);
            },$this->assistant->crud->connection);


        }catch (Exception $exception){
            $debugger_instance->add_error($exception->getMessage());
        }

        return $debugger_instance;
    }

    public function delete($id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($id){
                $this->assistant->crud->connection = $transaction->connection;
                $this->assistant->crud->modifier("teams","where id = :id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":id" => $id
                    )
                ));

                $transaction->status = 1;


            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message("Delete successful");
        }
        return $debugger;
    }
}