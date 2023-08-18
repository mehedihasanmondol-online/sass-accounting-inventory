<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 1:30 PM
 */

namespace System\SystemAccessibleMenu\Model;

trait SystemAccessibleMenuTrait{
    public $id = "";
    public $type = "";
    public $type_option = "";
    public $value = 0;
    public $user_id = "";
    public $time = "";
    public $active = 0;
}
class SystemAccessibleMenu{
    use SystemAccessibleMenuTrait;
}
class SystemAccessibleMenuSchema implements \ModelInterface
{
    use SystemAccessibleMenuTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}
class SystemAccessibleMenuView extends SystemAccessibleMenu {
    public function __construct()
    {
        $this->type = "system_accessible_menus.type";
        $this->type_option = "system_accessible_menus.type_option";
        $this->value = "system_accessible_menus.value";
        $this->user_id = "system_accessible_menus.user_id";
        $this->active = "system_accessible_menus.active";
    }
}
class SystemAccessibleMenuListView extends SystemAccessibleMenu {
    public function __construct()
    {
        $this->value = "system_accessible_menus.value";
        $this->user_id = "system_accessible_menus.user_id";
    }
}

class SystemAccessibleMenuStatusView extends SystemAccessibleMenu {
    public function __construct()
    {
        $this->value = "system_accessible_menus.value";
        $this->active = "system_accessible_menus.active";
    }
}
