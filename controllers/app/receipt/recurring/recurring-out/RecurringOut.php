<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 9/14/2021
 * Time: 8:29 PM
 */

class RecurringOut extends RecurringIn
{
    public function __construct($connection = null)
    {
        parent::__construct($connection);
        $this->document_type_option_id = 60;
    }

}