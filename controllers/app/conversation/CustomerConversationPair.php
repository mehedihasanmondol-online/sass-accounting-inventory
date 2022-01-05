<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 12/25/2021
 * Time: 2:08 PM
 */

class CustomerConversationPair
{
    public $model;
    public $assistant;

    use \App\CustomerConversationPair\Model\CustomerConversationPairTrait;

    public function __construct($connection=null)
    {
        $this->model = new App\CustomerConversationPair\Model\CustomerConversationPair();
        $this->assistant = new CommonAssistant($connection);

    }

    public function customer_chat_heads($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();

        $search_keyword = $requirement['search_keyword'] ?? '';

        $multiple_result = true;

        $logged_user_id = $this->assistant->client->logged_user_id();

        $columns = $this->assistant->crud->columns_by_model(new App\CustomerConversationPair\Model\CustomerConversationPairChatHeadListView());

        $sql = "
        left join customer_conversation_pair on 
        (
        (customer_conversation_pair.receiver = profiles.user_id and customer_conversation_pair.sender = '$logged_user_id') 
        or 
        (customer_conversation_pair.sender = profiles.user_id and customer_conversation_pair.receiver = '$logged_user_id') 
        )
        
        where customer_conversation_pair.active != :delete 
        
        and 
        (profiles.user_id like :admin or profiles.user_id like :system_designer) 
         ";


        $data = array(
            ":delete" => 2,
            ":admin" => (new IdInformation())->id_type("admin")."%",
            ":system_designer" => (new IdInformation())->id_type("system_designer")."%",
        );

        if ($search_keyword){
            $sql .= " and 
            ( 
            customer_conversation_pair.title like :title 
            )
            ";
            $data = array_merge($data,array(
                ":title" => "%$search_keyword%",
            ));
        }


        if ($limit){
            $sql .= " group by customer_conversation_pair.title,customer_conversation_pair.sender order by customer_conversation_pair.time desc  limit $skip,$limit ";
        }

        $debugger->data = $this->assistant->crud->retriever("profiles",$columns,$sql,$data,$multiple_result);

        array_multisort(array_column($debugger->data, 'last_time'), SORT_DESC, $debugger->data);

        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['time'] = $this->assistant->time->text_date_time("d M",$item['last_time']);
            $debugger->data[$index]['new_messages'] = 0;

        }

        $new_messages = $this->check_new_messages();
        if ($new_messages->data){
            $array_instance = new ArrayAction();
            foreach ($new_messages->data as $item){
                $filter = $array_instance->filter_in_array($debugger->data,array(
                    "sender" => $item['sender'],
                    "title" => $item['title']
                ),true,false,true);

                foreach ($filter as $index => $fitem){
                    $debugger->data[$index]['new_messages'] = $item['total'];
                }
            }
        }


        $debugger->status = 1;
        return $debugger;

    }

    public function create(){
        $this->last_time = $this->assistant->time->current_time_stamp();
        $save = $this->assistant->crud->creator("customer_conversation_pairs",$this->assistant->crud->prepare_insert_data($this->model,$this));
        return $save;
    }

    public function update(){
        return $this->assistant->crud->modifier("customer_conversation_pairs","where owner = :owner and peer = :peer and title = :title",array(
            "updates" => array(
                "last_time" => $this->last_time
            ),
            "condition_data" => array(
                ":owner" => $this->owner,
                ":peer" => $this->peer,
                ":title" => $this->title
            )
        ));

    }


    public function create_pairs(){
        $this->create();
        $this->owner = $this->peer;
        $this->peer = $this->assistant->client->logged_user_id();
        $this->create();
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
                $this->create_pairs();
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

    public function form_data_validation(){
        $debugger_instance = new Debugger();
        $validation_instance = new DataValidator();
        $rules = [
            'peer'                  => 'required',
            'title'                  => 'required',
        ];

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


        $this->peer = $_REQUEST['peer'] ?? $this->peer;
        $this->title = $_REQUEST['title'] ?? $this->title;
        $this->time = $this->assistant->time->current_time_stamp();
        $this->active = 1;
        $this->owner = $this->assistant->client->logged_user_id();

        return true;
    }
}