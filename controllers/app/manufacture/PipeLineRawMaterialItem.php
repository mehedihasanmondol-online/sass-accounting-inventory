<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/13/2021
 * Time: 9:52 PM
 */

class PipeLineRawMaterialItem extends FinishGoodsItem
{
    public function __construct($connection = null)
    {
        parent::__construct($connection);
        $this->table_name = "manufacture_pipeline_raw_material_items";

    }


}