<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/8/2021
 * Time: 11:30 AM
 */

class Slider
{
    public $model;
    public $assistant;

    use \App\Slider\Model\SliderTrait;

    public $images = array();
    public $location_name = '';
    public function __construct($connection = null)
    {

        $this->model = new App\Slider\Model\Slider();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\Slider\Model\SliderView());
        $sql = "
        where sliders.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("sliders",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if (!$result){
            $this->time = $this->assistant->time->current_time_stamp();
        }

        $image_instance = new SliderImage($this->assistant->crud->connection);
        $this->images = $image_instance->get_slider_images($id);
        $this->location_name = (new StringAction())->readable_text($this->location);

        return true;

    }

    public function get_slider(){
        return $this->assistant->crud->object_vars_by_model(new App\Slider\Model\SliderPropertyView(),$this);
    }

    public function get_slider_by_position($position){
        $columns = $this->assistant->crud->columns_by_model(new App\Slider\Model\SliderView());
        $sql = "
        where sliders.active = :active and sliders.location = :location ";
        $data = array(
            ":location" => $position,
            ":active" => 1,
        );

        $result = $this->assistant->crud->retriever("sliders",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        $image_instance = new SliderImage($this->assistant->crud->connection);
        $this->images = $image_instance->get_slider_images($this->id);
        $this->location_name = (new StringAction())->readable_text($this->location);
        return $this->get_slider();

    }
   
    public function get_sliders($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $array_instance = new ArrayAction();

        $search_keyword = $requirement['search_keyword'] ?? '';
        $type = $requirement['type'] ?? '';
        $ids = $requirement['ids'] ?? '';
        if (gettype($ids) != 'array'){
            $ids = explode(",",$ids);
        }

        $ids = $array_instance->remove_empty_elements($ids);

        $columns = $this->assistant->crud->columns_by_model(new App\Slider\Model\SliderListView());
        $sql = " where  sliders.active != :delete ";
        $data = array(
            ":delete" => 2,
        );

        if ($type){
            $sql .= " and sliders.type = :type ";
            $data[':type'] = $type;
        }

        if ($search_keyword){
            $sql .= " and (sliders.name like :name) ";
            $data[':name'] = "%".$search_keyword."%";
        }

        if ($ids){
            $join_ids = $this->assistant->crud->sql_in_maker($ids);
            $sql .= " and sliders.id in($join_ids) ";
        }

        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("sliders",$columns,$sql,$data,true);
        $debugger->status = 1;

        $debugger->add_property("limit", $limit);
        $debugger->add_property("limit_action", $ids ? 0 : 1);
        return $debugger;

    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $data_table = new DataTable("sliders");
        try{
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\Slider\Model\SliderListView());

        $sql = " 
         where  sliders.active != :delete and $data_table->like_sql 
         $data_table->order_sql
         ";
        $data = array(
            ":delete" => 2,
        );
        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);
        $debugger->status = 1;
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
        return $this->assistant->crud->retriever("sliders","id",$sql,$sql_data);

    }

    public function save_activity($action){
        $activity_instance = new Activity($this->assistant->crud->connection);
        $description = $this->name." ".$action."ed. #".$this->id;
        $activity_instance->user_id = $this->assistant->client->logged_user_id();
        $activity_instance->affected_id = $this->id;
        $activity_instance->description = $description;
        $activity_instance->table_name = "sliders";
        $activity_instance->device = $this->assistant->client->logged_user_device();
        $activity_instance->time = $this->assistant->time->current_time_stamp();
        $activity_instance->link = "slider/".$this->id;
        $activity_instance->create();
    }
    public function save_images(){
        $slider_image_instance = new SliderImage($this->assistant->crud->connection);
        foreach ($this->images as $item){
            $slider_image_instance->slider_id = $this->id;
            $slider_image_instance->caption = $item['caption'];
            $slider_image_instance->image = $item['image'];
            $slider_image_instance->link = $item['link'];
            $slider_image_instance->name = $item['name'];
            $slider_image_instance->button_text = $item['button_text'];
            $slider_image_instance->time = $this->assistant->time->current_time_stamp();
            $slider_image_instance->active = 1;

            $slider_image_instance->create();
            $slider_image_instance->id = $this->assistant->crud->last_insert_id();

            // update priority
            $this->assistant->crud->modifier("slider_images","where id = :id",array(
                "updates" => array(
                    "priority" => $slider_image_instance->id
                ),
                "condition_data" => array(
                    ":id" => $slider_image_instance->id
                )
            ));

        }
        return true;
    }
    public function image_data_collection(){
        $this->images = array();
        $debugger = new Debugger();
        //upload document proof image
        $upload_image = (new FileAction())->multiple_image_uploader("image","slider image");
        if ($upload_image->status){
            $upload_data = $upload_image->data;
            foreach ($upload_data as $index => $image){
                $this->images[] = array(
                    "image" => $image['file_path'],
                    "caption" => $_REQUEST['caption'][$index] ?? '',
                    "link" => $_REQUEST['link'][$index] ?? '',
                    "name" => $_REQUEST['slide_name'][$index] ?? '',
                    "button_text" => $_REQUEST['button_text'][$index] ?? '',
                );
            }
        }
        else{
            $debugger->merge_issues_from_other($upload_image);
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;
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
            $image_data = $this->image_data_collection();
            if (!$image_data->status){
                $debugger_instance->merge_issues_from_other($image_data);
            }

            /// নাম duplicate  কিনা চেক করে নিতে হবে। // step 3
//            $name_exist = $this->is_name_exist();
//            if ($name_exist){
//                $debugger_instance->add_message("Name already used");
//            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;
                $this->assistant->crud->creator("sliders",$this->assistant->crud->prepare_insert_data($this->model,$this));

                $this->id = $this->assistant->crud->last_insert_id();
                $this->save_images();
                //save activity
                $this->save_activity("add");

                $debugger_instance->data['id'] = $this->id;
                if (!$debugger_instance->issue_found()){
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

            // যেহেতু edit request তাই Form data এর মধ্যে id field আছে
            // Default value দিয়ে দিলাম
            $this->update_properties($_REQUEST['id'] ?? $this->id);

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();
            $image_data = $this->image_data_collection();
            if (!$image_data->status){
                $debugger_instance->merge_issues_from_other($image_data);
            }
            /// নাম duplicate  কিনা চেক করে নিতে হবে। // step 3
//            $name_exist = $this->is_name_exist();
//            if ($name_exist){
//                $debugger_instance->add_message("Name already used");
//            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //update slider
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("sliders",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this,array('time')),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));

                (new SliderImage($this->assistant->crud->connection))->delete_sliders($this->id);
                $this->save_images();

                //save activity
                $this->save_activity("edit");

                $debugger_instance->data['id'] = $this->id;
                if (!$debugger_instance->issue_found()){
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

    public function form_data_validation($update_areas=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $areas = [
            'name' => 'required',
            'location' => 'required',
            'caption' => 'array',
            'link' => 'array',
        ];
        $areas = array_merge($areas,$update_areas);

        $validation = $validation_instance->validate($areas,array(

        ));
        if (!$validation->status){
            $debugger_instance->messages = $validation->messages;
        }
        else{
            $debugger_instance->status = 1;
        }

        return $debugger_instance;
    }

    public function form_data_collection(){

        $this->active = 0;
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->location = $_REQUEST['location'] ?? $this->location;
        $this->time = $this->assistant->time->current_time_stamp();

        return true;
    }

    public function set_default_slider($id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("sliders","",array(
                    "updates" => array(
                        "default_slider" => 0
                    ),
                    "condition_data" => array(

                    )
                ));

                $this->assistant->crud->modifier("sliders","where id = :id",array(
                    "updates" => array(
                        "default_slider" => 1
                    ),
                    "condition_data" => array(
                        ":id" => $id
                    )
                ));

                $this->save_activity("default_slider_set");
                $transaction->status = 1;


            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message("Default slider set successful");
        }
        return $debugger;
    }

    public function delete($id){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use($id){
                $this->assistant->crud->connection = $transaction->connection;

                $this->assistant->crud->modifier("sliders","where id = :id",array(
                    "updates" => array(
                        "active" => 2
                    ),
                    "condition_data" => array(
                        ":id" => $id
                    )
                ));
                $this->save_activity("delete");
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