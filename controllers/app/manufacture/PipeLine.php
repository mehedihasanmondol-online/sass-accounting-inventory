<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/13/2021
 * Time: 9:54 PM
 */

class PipeLine extends RawToFinishGoods
{
    public function __construct($connection = null)
    {
       parent::__construct($connection);
       $this->table_name = "manufacture_pipelines";
       $this->document_type_option_id = 40;
    }

}