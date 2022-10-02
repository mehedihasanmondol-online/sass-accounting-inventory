<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/9/2021
 * Time: 11:06 AM
 */

class Auditor extends Admin
{
    public function __construct($connection = null)
    {
        parent::__construct($connection);
        $this->type = "auditor";
        $this->table_name = "auditors";
    }

}