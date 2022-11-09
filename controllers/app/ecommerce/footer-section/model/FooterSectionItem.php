<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\FooterSectionItem\Model;

trait FooterSectionItemTrait{
    public $id = "";
    public $footer_section_id = "";
    public $caption = "";
    public $link = "";
    public $type = "";
    public $priority = "";
    public $time = "";
    public $active = "";
}

class FooterSectionItem{
    use FooterSectionItemTrait;
}
class FooterSectionItemSchema implements \ModelInterface
{
    use FooterSectionItemTrait;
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

class FooterSectionItemView extends FooterSectionItem {
    public function __construct()
    {
       $this->id = "footer_section_items.id";
       $this->footer_section_id = "footer_section_items.footer_section_id";
       $this->caption = "footer_section_items.caption";
       $this->link = "footer_section_items.link";
       $this->type = "footer_section_items.type";
       $this->priority = "footer_section_items.priority";
       $this->time = "footer_section_items.time";
       $this->active = "footer_section_items.active";

    }
}

class FooterSectionItemListView extends FooterSectionItem {
    public $label = 'dynamic_pages.label';
    public $page_name = 'dynamic_pages.name as page_name';
    public $link_name = 'case when dynamic_pages.id is null then footer_section_items.link else dynamic_pages.name end as link_name';
    public function __construct()
    {
        $this->id = "footer_section_items.id";
        $this->footer_section_id = "footer_section_items.footer_section_id";
        $this->caption = "footer_section_items.caption";
        $this->link = "footer_section_items.link";
        $this->type = "footer_section_items.type";
        $this->priority = "footer_section_items.priority";
        $this->time = "footer_section_items.time";
        $this->active = "footer_section_items.active";

    }
}

