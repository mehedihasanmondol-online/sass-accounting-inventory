<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/10/2021
 * Time: 10:50 AM
 */

class Blog
{
    public $model;
    public $assistant;

    use \System\Blog\Model\BlogTrait;

    public $time_text = "";
    public $category_name = "";

    public function __construct($connection = null)
    {

        $this->model = new System\Blog\Model\Blog();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new System\Blog\Model\BlogView());
        $sql = "left join tags as category_tag on category_tag.id = blogs.category_id 
        where blogs.id = :id ";
        $data = array(
            ":id" => $id,
        );
        $result = $this->assistant->crud->retriever("blogs",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        $this->time_text = $this->assistant->time->text_date_time("",$this->time);

        return true;

    }
    public function get_blog(){
        return $this->assistant->crud->object_vars_by_model(new \System\Blog\Model\BlogPropertyView(),$this);
    }

    public function update_properties_by_label($label){
        $columns = $this->assistant->crud->columns_by_model(new System\Blog\Model\BlogView());
        $sql = "left join tags as category_tag on category_tag.id = blogs.category_id 
        where blogs.label = :label ";
        $data = array(
            ":label" => $label,
        );
        $result = $this->assistant->crud->retriever("blogs",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }
        $this->time_text = $this->assistant->time->text_date_time("",$this->time);

        return true;

    }
//    public function get_blogs(){
//        $debugger = new Debugger();
//        $columns = $this->assistant->crud->columns_by_model(new System\Blog\Model\BlogView());
//        $sql = "where blogs.active = :active";
//        $data = array(
//            ":active" => 1,
//        );
//        $debugger->data = $this->assistant->crud->retriever("blogs",$columns,$sql,$data,true);
//        $debugger->status = 1;
//        return $debugger;
//
//    }

    public function get_counting_categories(){
        $debugger = new Debugger();
        $columns = $this->assistant->crud->columns_by_model(new System\Blog\Model\BlogCountingCategoryView());
        $sql = "left join tags as category_tag on category_tag.id = blogs.category_id 
        where blogs.active = :active and blogs.category_id != :zero group by blogs.category_id ";
        $data = array(
            ":active" => 1,
            ":zero" => 0,
        );
        $debugger->data = $this->assistant->crud->retriever("blogs",$columns,$sql,$data,true);
        $debugger->status = 1;
        return $debugger;

    }

    public function recent_posts(){
        $debugger = new Debugger();
        $columns = $this->assistant->crud->columns_by_model(new System\Blog\Model\BlogRecentView());
        $sql = "
        where blogs.active = :active order by id desc limit 5";
        $data = array(
            ":active" => 1,
        );
        $debugger->data = $this->assistant->crud->retriever("blogs",$columns,$sql,$data,true);
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['time'] = $this->assistant->time->text_date_time("j M, Y",$item['time']);
        }
        $debugger->status = 1;
        return $debugger;

    }



    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $data_table = new DataTable("blogs");
        try{
            $data_table->column_update("category","category_tag.tag");
//            $data_table->column_update("bank_name","accounts_heads.name");
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \System\Blog\Model\BlogDataTableView());

        $sql = "
        left join tags as category_tag on category_tag.id = blogs.category_id 
         where  blogs.active != :delete 
         ";

        if ($data_table->like_sql){
            $sql .= " and $data_table->like_sql ";
        }

        $sql .= " $data_table->order_sql ";
        $data = array(
            ":delete" => 2,
        );
        $data = array_merge($data,$data_table->sql_bind_data);

//        echo $sql;
//        $this->assistant->print_array($data);
//        $this->assistant->print_array($columns);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);
        foreach ($debugger->data['data'] as $index => $item){
            $debugger->data['data'][$index]['time'] = $this->assistant->time->text_date_time(TIME_FORMAT,$item['time']);
        }
        $debugger->status = 1;
        return $debugger;

    }
    public function get_blogs($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $search_keyword = $requirement['search_keyword'] ?? '';
        $category = $requirement['category'] ?? 'All';
        $columns = $this->assistant->crud->columns_by_model(new \System\Blog\Model\BlogListView());
        $sql = " left join tags as category_tag on category_tag.id = blogs.category_id 
         where  (blogs.title like :title or blogs.name like :name) and blogs.active != :delete";
        $data = array(
            ":title" => "%".$search_keyword."%",
            ":name" => "%".$search_keyword."%",
            ":delete" => 2,
        );
        if ($category and $category != "All"){
            $sql .= " and category_tag.tag = :category ";
            $data[':category'] = $category;
        }
        if ($limit){
            $sql .= " limit $skip,$limit ";
        }
        $debugger->data = $this->assistant->crud->retriever("blogs",$columns,$sql,$data,true);
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['time'] = $this->assistant->time->text_date_time("j M, Y",$item['time']);
            $debugger->data[$index]['total_comment'] = $item['total_comment'] ? $item['total_comment'] : 0;
        }
        $debugger->status = 1;
        return $debugger;

    }

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'name' => 'required',
            'title' => 'required',
            'content' => 'required',
            'label' => 'required',
        ];

        $rules = array_merge($rules,$update_rules);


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
        $this->active = 0;
        $this->description = $_REQUEST['description'] ?? $this->description;
        $this->title = $_REQUEST['title'] ?? $this->title;
        $this->label = $_REQUEST['label'] ?? $this->label;
        $this->name = $_REQUEST['name'] ?? $this->name;
        $this->content = $_REQUEST['content'] ?? $this->content;
        $this->active = $_REQUEST['active'] ?? $this->active;
        $this->category_id = $_REQUEST['category_id'] ?? $this->category_id;
        $this->tags = $_REQUEST['seo_tags'] ?? $this->tags;

        $this->time = $this->assistant->time->current_time_stamp();
        return true;
    }

    public function save_image(){
        $debugger = new Debugger();
        $file_instance = new FileAction();

        $default_image_switch = 1;
        if ($this->id){
            $default_image_switch = 0;
        }

        //upload logo image
        $upload_image = $file_instance->image_uploader("image","blog image",$default_image_switch ? '' : '');
        if ($upload_image->status){
            $upload_data = $upload_image->data;
            $this->image = $upload_data['file_path'];
        }
        else{
            $debugger->merge_issues_from_other($upload_image);
        }




        if (!$debugger->issue_found()){
            $debugger->status = 1;
        }

        return $debugger;
    }

    public function is_label_exist(){
        $sql = " where label = :label and active != :active ";

        $sql_data = array(
            ":label" => $this->label,
            ":active" => 2,
        );

        /// editable is true source_key will be with not self user id
        if ($this->id){
            $sql .= " and id != :id";
            $sql_data[":id"] = $this->id;
        }

        return $this->assistant->crud->retriever("blogs","id",$sql,$sql_data);

    }

    public function create(){
        return $this->assistant->crud->creator("blogs",$this->assistant->crud->prepare_insert_data($this->model,$this));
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

            /// label duplicate  কিনা চেক করে নিতে হবে। // step 3
            if ($this->is_label_exist()){
                $debugger_instance->add_message("Label already exist");
            }

            $image_upload = $this->save_image();
            if (!$image_upload->status){
                $debugger_instance->merge_issues_from_other($image_upload);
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
                    $debugger_instance->data = $this->get_blog();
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
//            $this->image = "";

            /// এরপর ফর্ম এর ডাটা কালেক্ট করে নিতে হবে। step 2
            $this->form_data_collection();

            /// label duplicate  কিনা চেক করে নিতে হবে। // step 3

            if ($this->is_label_exist()){
                $debugger_instance->add_message("Label already exist");
            }

            $image_upload = $this->save_image();
            if (!$image_upload->status){
                $debugger_instance->merge_issues_from_other($image_upload);
            }

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //update vendor
                $sql = "where id = :id ";
                $this->assistant->crud->modifier("blogs",$sql,array(
                    "updates" => $this->assistant->crud->prepare_insert_data($this->model,$this),
                    "condition_data" => array(
                        ":id" => $this->id
                    )
                ));

                $debugger_instance->add_property('id',$this->id);
                if (!$debugger_instance->issue_found()){
                    $debugger_instance->data = $this->get_blog();
                    $debugger_instance->add_message('Changed has been saved');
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
                $this->assistant->crud->modifier("blogs","where id = :id",array(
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