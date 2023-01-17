<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 10/18/2021
 * Time: 4:00 PM
 */

class ReceiptWithdrawalExpenseOptionSwitch extends \App\Document\Model\DocumentActionSwitch
{
    use DocumentOptionSwitchIdTrait;

    public function __construct()
    {
        $this->edit = 1;
        $this->delete = 1;
        $this->check = 1;
        $this->cancel = 1;
        $this->payment = 1;
    }
}