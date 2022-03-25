<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 8/17/2021
 * Time: 8:25 AM
 */

namespace App\ManufactureTemplateFinishGoods\Model;

trait ManufactureTemplateFinishGoodsTrait{
    public $id = "";
    public $template_row_id = "";
    public $item_id = "";
    public $quantity = "";
    public $size_id = "";
    public $unit_id = "";
    public $active = "";
}

class ManufactureTemplateFinishGoods
{
    use ManufactureTemplateFinishGoodsTrait;
}
class ManufactureTemplateFinishGoodsSchema implements \ModelInterface {
    use ManufactureTemplateFinishGoodsTrait;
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

class ManufactureTemplateFinishGoodsView extends ManufactureTemplateFinishGoods {
    public function __construct()
    {
        $this->template_row_id = "manufacture_template_finish_goods.template_row_id";
        $this->item_id = "manufacture_template_finish_goods.item_id";
        $this->quantity = "manufacture_template_finish_goods.quantity";
        $this->size_id = "manufacture_template_finish_goods.size_id";
        $this->unit_id = "manufacture_template_finish_goods.unit_id";
    }
}
