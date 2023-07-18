<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 5:18 PM
 */

namespace App\AuthorityUserArea\Model;

trait AuthorityUserAreaTrait{
    public $id = "";
    public $user_id = "";
    public $area_id = "";
    public $parent_id = "";
}

class AuthorityUserArea{
    use AuthorityUserAreaTrait;
}

class AuthorityUserAreaSchema implements \ModelInterface
{
    use AuthorityUserAreaTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class AuthorityUserAreaView extends AuthorityUserArea {
    public function __construct()
    {
        $this->id = "authority_user_areas.id";
        $this->user_id = "authority_user_areas.user_id";
        $this->area_id = "authority_user_areas.area_id";
        $this->parent_id = "authority_user_areas.parent_id";
    }
}
class AuthorityUserAreaListView extends AuthorityUserArea {
    public $area_name = "monitoring_areas.name as area_name";
    public $area_parent_name = "parent_area.name as area_parent_name";
    public function __construct()
    {
        $this->user_id = "authority_user_areas.user_id";
        $this->area_id = "authority_user_areas.area_id";
        $this->parent_id = "authority_user_areas.parent_id";
    }
}
