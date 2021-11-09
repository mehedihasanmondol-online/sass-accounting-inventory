<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 11/9/2021
 * Time: 8:44 AM
 */

namespace System\AboutPageTeam\Model;


trait AboutPageTeamTrait{
    public $id = "";
    public $name = "";
    public $email = "";
    public $mobile = "";
    public $designation = "";
    public $image = "";
    public $description = "";
    public $display_field = "";
    public $time = "";
    public $active = "";
}

class AboutPageTeam
{
    use AboutPageTeamTrait;
}

class AboutPageTeamSchema implements \ModelInterface
{
    use AboutPageTeamTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}
class AboutPageTeamView extends AboutPageTeam {
    public $designation_id = "teams.designation as designation_id";
    public function __construct()
    {
        $this->id = "teams.id";
        $this->name = "teams.name";
        $this->email = "teams.email";
        $this->mobile = "teams.mobile";
        $this->designation = "tags.tag as designation";
        $this->description = "teams.description";
        $this->image = "teams.image";
        $this->display_field = "teams.display_field";
    }
}