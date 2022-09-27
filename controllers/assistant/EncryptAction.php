<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 2:51 PM
 */

class EncryptAction
{
    public $encrypt_string = "digitCare";
    public function encrypt($text){
        $text = (new StringAction())->make_key_of_string($text);
        $new_text = strlen($text).$text.$this->encrypt_string;
        return $new_text;
    }

    function barcode_generator($str,$type="TYPE_CODE_128"){
        if($type=="TYPE_CODE_128"){
            $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
            return base64_encode($generator->getBarcode($str, $generator::TYPE_CODE_128));
        }
        elseif($type=="TYPE_CODE_39"){
            $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
            return base64_encode($generator->getBarcode($str, $generator::TYPE_CODE_39));
        }
        elseif($type=="TYPE_INTERLEAVED_2_5"){
            $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
            return base64_encode($generator->getBarcode($str, $generator::TYPE_INTERLEAVED_2_5));
        }
        elseif($type=="TYPE_EAN_2"){
            $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
            return base64_encode($generator->getBarcode($str, $generator::TYPE_EAN_2));
        }
        elseif($type=="TYPE_UPC_A"){
            $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
            return base64_encode($generator->getBarcode($str, $generator::TYPE_UPC_A));
        }

    }


}