<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/9/2021
 * Time: 5:11 PM
 */

namespace App\SaleRepresentativeDistributor\Model;

trait SaleRepresentativeDistributorTrait{
    public $id = "";
    public $user_id = "";
    public $distributor_id = "";
}

class SaleRepresentativeDistributor{
    use SaleRepresentativeDistributorTrait;
}
class SaleRepresentativeDistributorSchema implements \ModelInterface
{
    use SaleRepresentativeDistributorTrait;
    public function get_schema()
    {
        // TODO: Implement get_schema() method.
    }
    public function table_name()
    {
        // TODO: Implement table_name() method.
    }
}

class SaleRepresentativeDistributorView {
    use SaleRepresentativeDistributorTrait;

    public $tag_name = "distributor_profile.name as distributor_name";
    public function __construct()
    {
        $this->distributor_id = "sale_representative_distributors.distributor_id";

    }
}
