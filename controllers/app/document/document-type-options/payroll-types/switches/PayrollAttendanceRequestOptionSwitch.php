<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/18/2021
 * Time: 4:00 PM
 */

class PayrollAttendanceRequestOptionSwitch extends \App\Document\Model\DocumentActionSwitch
{
    use DocumentOptionSwitchIdTrait;

    public function __construct()
    {
        $this->confirm = 1;
    }
}