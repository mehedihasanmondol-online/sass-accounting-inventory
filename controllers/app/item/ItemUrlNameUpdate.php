<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class ItemUrlNameUpdate
{
    public $assistant;

    public function __construct($connection = null)
    {
        $this->assistant = new CommonAssistant($connection);
    }

    public function get_items(){
        $columns = $this->assistant->crud->columns_by_model(new \App\Item\Model\ItemSimpleView());

        return $this->assistant->crud->retriever("items",$columns,"",array(),true);

    }

    public function execute(){
        $debugger = new Debugger();
        try{
            new MysqlTransaction(function ($transaction) use(&$debugger){
                $this->assistant->crud->connection = $transaction->connection;

                $delete_before = (new LastUpdate($this->assistant->crud->connection))->delete_last_update("item_url_name");

                if ($delete_before){
                    $item_instance = new Item($this->assistant->crud->connection);

                    foreach ($this->get_items() as $item){
                        $item_instance->name = $item['name'];
                        $item_instance->generate_url_name();

                        $this->assistant->crud->modifier("items","where item_id = :item_id",array(
                            "updates" => array(
                                "url_name" => $item_instance->url_name
                            ),
                            "condition_data" => array(
                                ":item_id" => $item['item_id']
                            )
                        ));
                    }


                    $transaction->status = 1;
                }



            },function ($transaction) use(&$debugger){
                $debugger->add_error($transaction->error);
            },$this->assistant->crud->connection);

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        if (!$debugger->issue_found()){
            $debugger->status = 1;
            $debugger->add_message("Url name generate successful");
        }
        return $debugger;
    }




}