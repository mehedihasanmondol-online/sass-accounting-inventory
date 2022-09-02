<?php
/**
 * Created by PhpStorm.
 * User: mhnoy
 * Date: 9/2/2022
 * Time: 7:09 AM
 */

class PosPrinter
{
    public $printer_types = array();
    public function __construct()
    {
        $this->printer_types = array(
            array(
                "name" => "Cups",
                "value" => "cups",
                "description" => "",
                "placeholder" => "Enter print server",
            ),
            array(
                "name" => "Mobile bluetooth",
                "value" => "mobile_bluetooth",
                "description" => "",
                "placeholder" => "",
            ),

            array(
                "name" => "Network",
                "value" => "network",
                "description" => "",
                "placeholder" => "Enter printer ip",
            ),
            array(
                "name" => "Linux usb",
                "value" => "linux_usb",
                "description" => "",
                "placeholder" => "Enter file name",
            ),
            array(
                "name" => "Windows usb",
                "value" => "windows_usb",
                "description" => "",
                "placeholder" => "Enter share name of receipt printer",
            ),
            array(
                "name" => "Windows lpt",
                "value" => "windows_lpt",
                "description" => "",
                "placeholder" => "Enter lpt",
            ),
            array(
                "name" => "SMB",
                "value" => "smb",
                "description" => "",
                "placeholder" => "Enter smb path",
            )
        );
    }

    function pos_printer_types($type){
        return (new ArrayAction())->filter_in_array($this->printer_types,array(
            "value" => $type
        ),false);
    }

}