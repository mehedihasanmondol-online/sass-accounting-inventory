<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/13/2021
 * Time: 9:40 PM
 */

namespace App\FinishGoods\Model;

trait FinishGoodsTrait{
    public $id = "";
    public $document_id = "";
    public $raw_material_grand_total = "";
    public $finish_goods_grand_total = "";
    public $issue_date = "";
    public $note = "";
    public $memo_number = "";
    public $active = "";
    public $pipeline_to_finish_goods = "";
}

class FinishGoods
{
    use FinishGoodsTrait;
}

class FinishGoodsSchema implements \ModelInterface {
    use FinishGoodsTrait;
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

class FinishGoodsView extends FinishGoods {
    public function __construct($table_name="manufacture_finish_goods")
    {
        $this->document_id = "$table_name.document_id";

        $this->raw_material_grand_total = "$table_name.raw_material_grand_total";
        $this->issue_date = "$table_name.issue_date";
        $this->memo_number = "$table_name.memo_number";
        $this->finish_goods_grand_total = "$table_name.finish_goods_grand_total";
        $this->note = "$table_name.note";
        $this->active = "$table_name.active";
        $this->pipeline_to_finish_goods = "$table_name.pipeline_to_finish_goods";


    }
}

class FinishGoodsDocumentView extends FinishGoodsView {
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $check_status = "documents.check_status";
    public $document_type = "documents.type as document_type";
    public $document_type_option = "documents.type_option document_type_option";

    public $creator_id = "documents.creator_id";
    public $receiver_id = "documents.receiver_id";
    public $check_user_id = "checked_documents.user_id as check_user_id";

    public $sender_branch_name = "branches.name as sender_branch_name";
    public $sender_branch_address = "branches.address as sender_branch_address";

    public $branch_id = "documents.branch_id";


    public $check_status_text = "case when checked_documents.id is null then 0 else checked_documents.status end as check_status_text";


    public function __construct($table_name="manufacture_finish_goods")
    {
        parent::__construct($table_name);
    }
}

class FinishGoodsDocumentCustomPropertyView{
    public $document_type_option_name = "";
    public $print_date = "";
    public $document_time = "";
    public $different_date = "";
    public $issue_date = "";
    public $coordinator_names = "";
    public $coordinator_ids = "";
    public $finish_goods = array();
    public $raw_materials = array();
    public $amount_as_words = "";
    public $support_images = "";
    public $support_image_available = 0;
    public $date_format_issue_date = "";
    public $activities = array();
}

class FinishGoodsBasicView extends FinishGoods {
    public $member_id = "documents.member_id";
    public $time = "documents.time";
    public $flag = "creator_profile.name as flag";
    public $check_status = "documents.check_status";
    public $payment_status = "documents.payment_status";
    public $type_option = "documents.type_option";
    public function __construct($table_name="manufacture_finish_goods")
    {
        $this->document_id = "$table_name.document_id";
        $this->memo_number = "$table_name.memo_number";
        $this->active = "$table_name.active";
    }
}