<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/17/2021
 * Time: 9:04 AM
 */

namespace App\ItemReview\Model;

trait ItemReviewTrait
{
    public $id = "";
    public $document_id = "";
    public $branch_item_id = "";
    public $rating = "";
    public $review = "";
    public $active = "";
    public $time = "";

}


class ItemReview
{
    use ItemReviewTrait;
}

class ItemReviewSchema implements \ModelInterface{
    use ItemReviewTrait;
    public function get_schema(){
        /// to be continue when available time

//        $this->type = new \ModelFieldDesigner("type","30","varchar","index","");
//        $this->type_option = new \ModelFieldDesigner("type","30","varchar","index","");
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class ItemReviewView extends ItemReview{

    public function __construct()
    {
        $this->id = "item_reviews.id";
        $this->document_id = "item_reviews.document_id";
        $this->branch_item_id = "item_reviews.branch_item_id";
        $this->review = "item_reviews.review";
        $this->rating = "item_reviews.rating";
        $this->time = "item_reviews.time";

    }
}

class ItemReviewDataTableView extends ItemReview{
    public $item_name = "items.name as item_name";
    public $customer_name = "profiles.name as customer_name";
    public function __construct()
    {
        $this->id = "item_reviews.id";
        $this->review = "item_reviews.review";
        $this->rating = "item_reviews.rating";
        $this->time = "item_reviews.time";

    }
}




