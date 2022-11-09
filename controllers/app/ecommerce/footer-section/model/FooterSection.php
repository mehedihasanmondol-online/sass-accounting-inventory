<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\FooterSection\Model;

trait FooterSectionTrait{
    public $id = "";
    public $name = "";
    public $time = "";
    public $active = "";
}

class FooterSection{
    use FooterSectionTrait;
}
class footer_sectionschema implements \ModelInterface
{
    use FooterSectionTrait;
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

class FooterSectionView extends FooterSection {
    public function __construct()
    {
       $this->id = "footer_sections.id";
       $this->name = "footer_sections.name";
       $this->time = "footer_sections.time";
       $this->active = "footer_sections.active";

    }
}

class FooterSectionListView extends FooterSection {
    public function __construct()
    {
        $this->id = "footer_sections.id";
        $this->name = "footer_sections.name";
        $this->time = "footer_sections.time";
        $this->active = "footer_sections.active";

    }
}


class FooterSectionPropertyView extends FooterSectionView {
    public $items = true;


}

