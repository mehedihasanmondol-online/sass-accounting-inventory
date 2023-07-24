<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/10/2021
 * Time: 10:50 AM
 */

class BlogComment
{
    public $model;
    public $assistant;

    use \System\BlogComment\Model\BlogCommentTrait;

    public $time_text = "";
    public $category_name = "";

    public function __construct($connection = null)
    {

        $this->model = new System\BlogComment\Model\BlogComment();
        $this->assistant = new CommonAssistant($connection);

    }

    public function get_blog(){
        return $this->assistant->crud->object_vars_by_model(new \System\Blog\Model\BlogPropertyView(),$this);
    }

    public function get_comments($blog_id,$limit=0){
        $debugger = new Debugger();
        $columns = $this->assistant->crud->columns_by_model(new System\BlogComment\Model\BlogCommentListView());
        $sql = "left join profiles on blog_comments.user_id = profiles.user_id 
        where blog_comments.active = :active and blog_comments.blog_id = :blog_id order by id desc ";
        $data = array(
            ":active" => 1,
            ":blog_id" => $blog_id,
        );

        if ($limit){
            $sql .= " limit $limit";
        }
        $debugger->data = $this->assistant->crud->retriever("blog_comments",$columns,$sql,$data,true);
        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['time'] = $this->assistant->time->text_date_time("j M, Y",$item['time']);
        }
        $debugger->status = 1;
        return $debugger;

    }

    public function form_data_validation($update_rules=array()){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'blog_id' => 'required',
            'comment' => 'required',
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
        $this->active = 1;
        $this->comment = $_REQUEST['comment'] ?? $this->comment;
        $this->blog_id = $_REQUEST['blog_id'] ?? $this->blog_id;
        $this->time = $this->assistant->time->current_time_stamp();
        $this->user_id = $this->assistant->client->logged_user_id();
        return true;
    }

    public function create(){
        return $this->assistant->crud->creator("blog_comments",$this->assistant->crud->prepare_insert_data($this->model,$this));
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

            if ($debugger_instance->issue_found()){
                return $debugger_instance;
            }

            new MysqlTransaction(function ($transaction) use(&$debugger_instance){
                $this->assistant->crud->connection = $transaction->connection;

                //save
                $this->create();

                $debugger_instance->add_property('id',$this->id);

                if (!$debugger_instance->issue_found()){
                    $debugger_instance->data = $this->get_comments($this->blog_id)->data[0];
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
                $this->assistant->crud->modifier("blog_comments","where id = :id",array(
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