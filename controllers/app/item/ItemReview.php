<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

class ItemReview
{
    public $model;
    public $assistant;

    use \App\ItemReview\Model\ItemReviewTrait;


    public function __construct($connection = null)
    {

        $this->model = new App\ItemReview\Model\ItemReview();
        $this->assistant = new CommonAssistant($connection);
    }

    public function update_properties($id){
        $columns = $this->assistant->crud->columns_by_model(new App\ItemReview\Model\ItemReviewView());
        $sql = "
        where item_reviews.id = :id";
        $data = array(
            ":id" => $id,
        );

        $result = $this->assistant->crud->retriever("item_reviews",$columns,$sql,$data);
        foreach ($result as $key => $value){
            $this->$key = $value;
        }

        return true;

    }

    public function create(){
        $create = $this->assistant->crud->creator("item_reviews",$this->assistant->crud->prepare_insert_data($this->model,$this));
        $this->id = $this->assistant->crud->last_insert_id();
        return $create;
    }


    function item_rating_data($item_id){
        $result = array(
            array(
                "total_star" => 0,
                "percent" => 0,
                "star_number" => 5
            ),
            array(
                "total_star" => 0,
                "percent" => 0,
                "star_number" => 4
            ),
            array(
                "total_star" => 0,
                "percent" => 0,
                "star_number" => 3
            ),
            array(
                "total_star" => 0,
                "percent" => 0,
                "star_number" => 2
            ),
            array(
                "total_star" => 0,
                "percent" => 0,
                "star_number" => 1
            ),
        );
        $rating_data = $this->assistant->crud->retriever("item_reviews","rating","
        left join branch_items on branch_items.branch_item_id = item_reviews.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
        where items.item_id = :item_id",array(
            ":item_id" => $item_id
        ),true);

        $array_instance = new ArrayAction();
        foreach ($result as $key => $info){
            $filter = $array_instance->query_in_array($rating_data,array(
                "rating" => $info['star_number']
            ));
            $result[$key]["total_star"] = count($filter);
        }
        $average = 0;
        $total_rating = 0;
        $total_rating_person = 0;
        foreach ($result as $key => $info){
            $total_rating += $info['star_number'] * $info['total_star'];
            $total_rating_person += $info['total_star'];
        }

        /// maker percent
        foreach ($result as $key => $info){
            if ($total_rating_person){
                $result[$key]["percent"] = $info['total_star'] * 100 / $total_rating_person;
            }
        }

        if ($this->assistant->number->is_divisional($total_rating,$total_rating_person)){
            $average = $total_rating / $total_rating_person;
        }

        return array(
            "ratings" => $result,
            "average" => $average
        );
    }

    public function data_table_format_list($requirement=array()){
        $debugger = new Debugger();
        $item_id = $requirement['item_id'] ?? '';
        $data_table = new DataTable("item_reviews");
        try{
            $data_table->sql_generate();

        }catch (Exception $exception){
            $debugger->add_error($exception->getMessage());
        }

        $columns = $this->assistant->crud->columns_by_model(new \App\ItemReview\Model\ItemReviewDataTableView());

        $sql = "
        left join branch_items on branch_items.branch_item_id = item_reviews.branch_item_id 
        left join items on items.item_id = branch_items.item_id 
         left join documents on documents.document_id = item_reviews.document_id 
        left join profiles on profiles.user_id = documents.receiver_id 
         where  item_reviews.active != :delete 
         ";
        $data = array(
            ":delete" => 2,
        );
        if ($item_id){
            $sql .= " and items.item_id = :item_id ";
            $data[':item_id'] = $item_id;
        }


//        $sql .= " and $data_table->like_sql
//         $data_table->order_sql ";


        $data = array_merge($data,$data_table->sql_bind_data);
        $debugger->data = $data_table->get_formatted_data($sql,$data,$columns);

        $debugger->status = 1;
        return $debugger;

    }




}