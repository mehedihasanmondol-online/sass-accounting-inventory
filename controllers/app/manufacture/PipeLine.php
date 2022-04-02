<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 4/2/2022
 * Time: 1:49 PM
 */

class PipeLine extends FinishGoods
{
    public function __construct($connection = null)
    {
        parent::__construct($connection);

        $this->document_type_option_id = 40;
        $this->table_name = "manufacture_pipelines";
    }
}