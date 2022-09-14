<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/13/2021
 * Time: 11:00 AM
 */

namespace App\Store\Model;

trait StoreTrait{
    public $id = "";
    public $store_id = "";
    public $member_id = "";
    public $name = "";
    public $contact_number = "";
    public $country = "";
    public $post_code = "";
    public $email = "";
    public $web_address = "";
    public $address = "";
    public $since = "";
    public $banner = "";
    public $logo = "";
    public $time = "";
    public $active = "";
    public $sale_representative_id = "";
    public $latitude = "";
    public $longitude = "";
}

class Store{
    use StoreTrait;
}
class StoreSchema implements \ModelInterface
{
    use StoreTrait;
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

class StoreView extends Store {
    public $sale_representative_name = "sale_representative_profile.name as sale_representative_name";
    public function __construct()
    {
       $this->store_id = "stores.store_id";
       $this->member_id = "stores.member_id";
       $this->name = "stores.name";
       $this->address = "stores.address";
       $this->contact_number = "stores.contact_number";
       $this->banner = "stores.banner";
       $this->logo = "stores.logo";
       $this->active = "stores.active";
       $this->sale_representative_id = "stores.sale_representative_id";
       $this->latitude = "stores.latitude";
       $this->longitude = "stores.longitude";

    }
}

class StoreListView extends Store {
    public $sale_representative_name = "sale_representative_profile.name as sale_representative_name";
    public function __construct()
    {
       $this->store_id = "stores.store_id";
       $this->member_id = "stores.member_id";
       $this->name = "stores.name";
       $this->logo = "stores.logo";
       $this->active = "stores.active";
       $this->address = "stores.address";

    }
}

class StoreListMapRadiusView extends Store {
    public $sale_representative_name = "sale_representative_profile.name as sale_representative_name";
    public $distance = "SQRT(
    POW(69.1 * (latitude - :startlat), 2) +
    POW(69.1 * (:startlng - longitude) * COS(latitude / 57.3), 2)) AS distance";

    public function __construct()
    {
       $this->store_id = "stores.store_id";
       $this->member_id = "stores.member_id";
       $this->name = "stores.name";
       $this->logo = "stores.logo";
       $this->active = "stores.active";
       $this->address = "stores.address";

    }
}

class StoreDocumentView extends Store {
    public $banner_image = "stores.banner as banner_image";
    public $receiver_company_name = "stores.name as receiver_company_name";
    public $receiver_mobile = "stores.contact_number as receiver_mobile_number";
    public $receiver_address = "stores.address as receiver_address";

    public function __construct()
    {
       $this->name = "stores.name as store_name";

    }
}

