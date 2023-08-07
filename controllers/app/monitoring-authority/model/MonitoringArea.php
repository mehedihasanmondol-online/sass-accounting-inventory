<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/11/2021
 * Time: 5:18 PM
 */

namespace App\MonitoringArea\Model;

trait MonitoringAreaTrait{
    public $id = "";
    public $name = "";
    public $parent = "";
    public $type = "";
    public $time = "";
    public $active = 0;
}

class MonitoringArea{
    use MonitoringAreaTrait;
}

class MonitoringAreaSchema implements \ModelInterface
{
    use MonitoringAreaTrait;

    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}
class MonitoringAreaView extends MonitoringArea {
    public $parent_name = "parent_area.name as parent_name";
    public function __construct()
    {
        $this->id = "monitoring_areas.id";
        $this->type = "monitoring_areas.type";
        $this->parent = "monitoring_areas.parent";
        $this->name = "monitoring_areas.name";
        $this->active = "monitoring_areas.active";
    }
}
class MonitoringAreaListView extends MonitoringArea {
    public $parent_name = "case when parent_area.id is null then 'World' else parent_area.name end as parent_name";
    public function __construct()
    {
        $this->name = "monitoring_areas.name";
        $this->type = "monitoring_areas.type";
        $this->parent = "monitoring_areas.parent";
        $this->id = "monitoring_areas.id";
    }
}
