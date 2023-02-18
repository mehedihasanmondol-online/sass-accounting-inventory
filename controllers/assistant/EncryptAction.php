<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 7/6/2021
 * Time: 2:51 PM
 */

use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\LabelAlignment;
use Endroid\QrCode\QrCode;


class EncryptAction
{
    public $encrypt_string = "digitCare";
    public function encrypt($text){
        $text = (new StringAction())->make_key_of_string($text);
        $new_text = strlen($text).$text.$this->encrypt_string;
        return $new_text;
    }

    function barcode_generator($code,$base64encode=true){
        $generator = new \Picqer\Barcode\BarcodeGeneratorPNG();
        $jpg_image = imagecreatefromstring( $generator->getBarcode($code, $generator::TYPE_CODE_128,3,150) );
        $orig_width  = imagesx($jpg_image);
        $orig_height = imagesy($jpg_image);
        $padding = 20;
        $font_size = 30;


        $font_path = PROJECT_ROOT.'static/app/assets/css/fonts/Roboto-Regular.ttf';
        $text_bound = imageftbbox(30, 0, $font_path, $code);

        //Get the text upper, lower, left and right corner bounds
        $lower_left_x =  $text_bound[0];
        $lower_left_y =  $text_bound[1];
        $lower_right_x = $text_bound[2];
        $lower_right_y = $text_bound[3];
        $upper_right_x = $text_bound[4];
        $upper_right_y = $text_bound[5];
        $upper_left_x =  $text_bound[6];
        $upper_left_y =  $text_bound[7];


        //Get Text Width and text height
        $text_width =  $lower_right_x - $lower_left_x; //or  $upper_right_x - $upper_left_x
        $text_height = $lower_right_y - $upper_right_y; //or  $lower_left_y - $upper_left_y

        $output_height = $orig_height + ($padding * 2) + $text_height;
        $output_width = $orig_width + ($padding * 2);

        //Get the starting position for centering
        $start_x_offset = ($output_width - $text_width) / 2;
        $start_y_offset = ($output_height - $text_height) / 2;



        // Create your canvas containing both image and text
        $canvas = imagecreatetruecolor( $output_width, $output_height );
        $bcolor = imagecolorallocate( $canvas, 255, 255, 255 );
        // Add background colour into the canvas
        imagefilledrectangle( $canvas, 0, 0, $output_width, $output_height, $bcolor );
        // Save image to the new canvas
        imagecopyresampled( $canvas, $jpg_image, $padding, $padding, 0, 0, $orig_width, $orig_height, $orig_width, $orig_height );



        imagettftext( $canvas, $font_size, 0, $start_x_offset,$orig_height + $text_height + $padding , 0, $font_path, $code) ;

        $barcode_blob = "";
        // Using imagepng() results in clearer text compared with imagejpeg()
        ob_start();
        imagepng($canvas);
        $barcode_blob = ob_get_clean();
        imagedestroy($canvas);

        if ($base64encode){
            $barcode_blob = base64_encode($barcode_blob);
        }
        return $barcode_blob;

    }

    function barcode_zip($codes,$folder_name,$folder_file_limit=500){
        $file_url = "";
        $zip = new ZipArchive();
        $directory = "uploads/export/barcode/".(new WebSiteHandShack())->customer_id."/".$folder_name;
        $ZipFileName = (new FileAction())->folder_maker($directory).$folder_name.".zip";
        if ($zip->open(PROJECT_ROOT.$ZipFileName, ZIPARCHIVE::CREATE | ZIPARCHIVE::OVERWRITE) !== true)
        {
            throw new Exception("Cannot Open for writing");
        }

        $total_code = count($codes);
        $folders = array("1to".$total_code);
        if ($total_code > $folder_file_limit){
            $folders = array();
            $number_of_folder = ceil($total_code / $folder_file_limit);
            for ($i=1;$i<=$number_of_folder;$i++){
                $folders[] = (($i * $folder_file_limit)  - $folder_file_limit + 1)."to".($i * $folder_file_limit);
            }
        }

        foreach ($folders as $folder){
            $folder_explode = explode("to",$folder);
            $zip->addEmptyDir($folder);
            for ($i=$folder_explode[0];$i<=$folder_explode[1];$i++){
                $zip->addFromString( $folder."/".$codes[$i-1].".png",  $this->barcode_generator($codes[$i-1],false));
                if ($i >=$total_code){
                    break;
                }
            }

        }


        $zip->close();

        $settings_instance = new Setting();
        if ($settings_instance->external_storage){
            $cloud_storage_bucket = new CloudStorageBucket();
            $file_url = $cloud_storage_bucket->upload_file(PROJECT_ROOT.$ZipFileName,$ZipFileName);
            if (file_exists(PROJECT_ROOT.$ZipFileName)){
                unlink(PROJECT_ROOT.$ZipFileName);
            }
        }
        else{
            $file_url = (new Server())->site_protocol()."://".(new Client())->main_domain()."/".$ZipFileName;
        }
        return $file_url;

    }

    function qrcode_generator($code){
        // Create a basic QR code
        $qrCode = new QrCode($code);
        $qrCode->setSize(300);
        $qrCode->setMargin(10);

// Set advanced options
        $qrCode->setWriterByName('png');
        $qrCode->setEncoding('UTF-8');
        $qrCode->setErrorCorrectionLevel(ErrorCorrectionLevel::HIGH());
        $qrCode->setForegroundColor(['r' => 0, 'g' => 0, 'b' => 0, 'a' => 0]);
        $qrCode->setBackgroundColor(['r' => 255, 'g' => 255, 'b' => 255, 'a' => 0]);
        $qrCode->setLabel($code, 16, PROJECT_ROOT.'static/app/assets/css/fonts/Roboto-Regular.ttf', LabelAlignment::CENTER());
//        $qrCode->setLogoPath(PROJECT_ROOT.$ZipFileName);
        $qrCode->setLogoSize(150, 200);
        $qrCode->setValidateResult(false);

// Round block sizes to improve readability and make the blocks sharper in pixel based outputs (like png).
// There are three approaches:
        $qrCode->setRoundBlockSize(true, QrCode::ROUND_BLOCK_SIZE_MODE_MARGIN); // The size of the qr code is shrinked, if necessary, but the size of the final image remains unchanged due to additional margin being added (default)
        $qrCode->setRoundBlockSize(true, QrCode::ROUND_BLOCK_SIZE_MODE_ENLARGE); // The size of the qr code and the final image is enlarged, if necessary
        $qrCode->setRoundBlockSize(true, QrCode::ROUND_BLOCK_SIZE_MODE_SHRINK); // The size of the qr code and the final image is shrinked, if necessary

// Set additional writer options (SvgWriter example)
        $qrCode->setWriterOptions(['exclude_xml_declaration' => true]);

// Directly output the QR code
//        header('Content-Type: '.$qrCode->getContentType());
//        echo $qrCode->writeString();

// Save it to a file
//        $qrCode->writeFile(PROJECT_ROOT.$ZipFileName);

// Generate a data URI to include image data inline (i.e. inside an <img> tag)
        return $dataUri = $qrCode->writeDataUri();
    }


}