<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 12/25/2021
 * Time: 2:08 PM
 */

class CustomerConversationPair extends CustomerConversationProperties
{
    public $model;
    public $assistant;

    use \App\CustomerConversationPair\Model\CustomerConversationPairTrait;


    public $sender = "";
    public $receiver = "";
    public $assigned = 0;

    public function __construct($connection=null)
    {
        $this->model = new App\CustomerConversationPair\Model\CustomerConversationPair();
        $this->assistant = new CommonAssistant($connection);

    }

    public function update_properties($owner,$peer,$title){
        $columns = $this->assistant->crud->columns_by_model(new \App\CustomerConversationPair\Model\CustomerConversationPairView());
        $sql = "where owner = :owner and peer = :peer and title = :title ";
        $data = array(
            ":owner" => $owner,
            ":peer" => $peer,
            ":title" => $title,
        );

        $result = $this->assistant->crud->retriever("customer_conversation_pairs",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        if ($result){
            $this->assigned = 1;
        }
        else{
            $this->assigned = 0;
            $this->owner = $owner;
            $this->peer = $peer;
            $this->title = $title;
        }
        return true;

    }


    public function customer_chat_heads($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();

        $search_keyword = $requirement['search_keyword'] ?? '';

        $multiple_result = true;

        $logged_user_id = $this->assistant->client->logged_user_id();

        $columns = $this->assistant->crud->columns_by_model(new App\CustomerConversationPair\Model\CustomerConversationChatHeadListView());

        $sql = "left join profiles on profiles.user_id = customer_conversation_pairs.peer 
        left join user_location_activity on customer_conversation_pairs.peer = user_location_activity.user_id 
        and user_location_activity.last_active_time > :current_time 
        and customer_conversation_pairs.active = :only_admin_support 
        where customer_conversation_pairs.active != :delete
         and customer_conversation_pairs.owner = :owner
         and customer_conversation_pairs.peer != :default_support_id
        ";


        $data = array(
            ":delete" => 2,
            ":only_admin_support" => 1,
            ":default_support_id" => $this->default_support_id,
            ":owner" => $logged_user_id,
            ":current_time" => $this->assistant->time->current_time_stamp(),

        );

        if ($search_keyword){
            $sql .= " and 
            ( 
            customer_conversation_pairs.title like :title 
            )
            ";
            $data = array_merge($data,array(
                ":title" => "%$search_keyword%",
            ));
        }


        if ($limit){
            $sql .= " group by customer_conversation_pairs.title,customer_conversation_pairs.peer order by customer_conversation_pairs.last_time desc  limit $skip,$limit ";
        }

        $debugger->data = $this->assistant->crud->retriever("customer_conversation_pairs",$columns,$sql,$data,$multiple_result);

        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['time'] = $this->assistant->time->text_date_time("d M",$item['last_time']);
            $debugger->data[$index]['new_messages'] = 0;

        }

        $new_messages = (new CustomerConversation($this->assistant->crud->connection))->check_new_messages();
        if ($new_messages->data){
            $array_instance = new ArrayAction();
            foreach ($new_messages->data as $item){
                $filter = $array_instance->filter_in_array($debugger->data,array(
                    "peer" => $item['sender'],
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

    public function support_chat_heads($requirement=array(),$limit=0,$skip=0){
        $debugger = new Debugger();
        $search_keyword = $requirement['search_keyword'] ?? '';

        $multiple_result = true;


        $columns = $this->assistant->crud->columns_by_model(new App\CustomerConversationPair\Model\SupportConversationChatHeadListView());

        $logged_user_id = (new CustomerConversationProperties())->default_support_id;

        $sql = "left join profiles on profiles.user_id = customers.user_id 
        
        left join customer_conversation_pairs on 
        
        customer_conversation_pairs.peer = customers.user_id 
        and 
        customer_conversation_pairs.owner = '$logged_user_id'
        
        where customers.active != :delete  ";

        $data = array(
            ":delete" => 2,
        );
        if ($search_keyword){
            $sql .= " and 
            ( 
            profiles.name like :customer_name or
            profiles.mobile like :customer_mobile 
            )
            ";
            $data = array_merge($data,array(
                ":customer_name" => "%$search_keyword%",
                ":customer_mobile" => "%$search_keyword%",
            ));
        }


        if ($limit){
            $sql .= " order by customer_conversation_pairs.last_time desc limit $skip,$limit ";
        }

        $debugger->data = $this->assistant->crud->retriever("customers",$columns,$sql,$data,$multiple_result);

        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['last_time'] = $item['last_time'] ? $item['last_time'] : $item['customer_time'];

        }
//        array_multisort(array_column($debugger->data, 'last_time'), SORT_DESC, $debugger->data);

        foreach ($debugger->data as $index => $item){
            $debugger->data[$index]['time'] = $this->assistant->time->text_date_time("d M",$item['last_time']);
            $debugger->data[$index]['new_messages'] = 0;
        }

        $new_messages = (new CustomerConversation($this->assistant->crud->connection))->check_new_messages();
        if ($new_messages->data){
            $array_instance = new ArrayAction();
            foreach ($new_messages->data as $item){
                $filter = $array_instance->filter_in_array($debugger->data,array(
                    "peer" => $item['sender'],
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

    public function default_support_heads(){
        $debugger = new Debugger();
        $debugger->data = array(
            array(
                "peer" => $this->default_support_id,
                "box_type" => "customer",
                "online" => 1,
                "pair" => (new CustomerConversationPair($this->assistant->crud->connection))->is_paired($this->assistant->client->logged_user_id(),$this->default_support_id) ? 1 : 0,
                "new_messages" => 0,
                "title" => "Support",
                "avatar" => (new FileAction())->default_image('support'),
                "last_time" => $this->assistant->time->current_time_stamp(),
                "time" => $this->assistant->time->text_date_time("d M",$this->assistant->time->current_time_stamp()),
            )
        );
        $debugger->status = 1;

        return $debugger;

    }
    public function update_online_status(){
        $user_location_activity_instance = new UserLocationActivity($this->assistant->crud->connection);

        $user_location_activity_instance->user_id = $this->assistant->client->logged_user_id();
        $user_location_activity_instance->update_properties($user_location_activity_instance->user_id);

        $user_location_activity_instance->last_active_time = $this->assistant->time->next_time(0,0,0,"Y-m-d H:i:s",$this->assistant->time->current_time_stamp(),5);
        $user_location_activity_instance->last_latitude = 0;
        $user_location_activity_instance->last_longitude = 0;
        $user_location_activity_instance->assign();
    }
    public function update_pair_time(){
        $customer_conversation_pair_instance = new CustomerConversationPair($this->assistant->crud->connection);
        ///pair 1
        $customer_conversation_pair_instance->title = $this->title;
        $customer_conversation_pair_instance->owner = $this->sender;
        $customer_conversation_pair_instance->peer = $this->receiver;
        $customer_conversation_pair_instance->last_time = $this->time;
        $customer_conversation_pair_instance->update();
        //pair 2
        $customer_conversation_pair_instance->owner = $this->receiver;
        $customer_conversation_pair_instance->peer = $this->sender;
        $customer_conversation_pair_instance->update();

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
        $this->update_properties($this->owner,$this->peer,$this->title);
        $this->assign();
        $this->owner = $this->peer;
        $this->peer = $this->assistant->client->logged_user_id();

        if ($this->assistant->client->logged_user_type() != "customer"){
            $this->peer = (new CustomerConversationProperties())->default_support_id;
        }
        $this->update_properties($this->owner,$this->peer,$this->title);
        $this->assign();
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
    public function assign(){
        if (!$this->assigned){
            $this->create();
        }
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

        if ($this->assistant->client->logged_user_type() != "customer"){
            $this->owner = (new CustomerConversationProperties())->default_support_id;
        }


        return true;
    }

    public function is_paired($owner_id,$peer_id){
        return $this->assistant->crud->retriever("customer_conversation_pairs",
            "id",
            "where owner = :owner and peer = :peer",
            array(
                "owner" => $owner_id,
                "peer" => $peer_id
            )
        );
    }
}