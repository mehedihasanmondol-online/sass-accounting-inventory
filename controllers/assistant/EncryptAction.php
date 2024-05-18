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
//        $text_height = $lower_right_y - $upper_right_y; //or  $lower_left_y - $upper_left_y
        $text_height = 0; //or  $lower_left_y - $upper_left_y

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



//        imagettftext( $canvas, $font_size, 0, $start_x_offset,$orig_height + $text_height + $padding , 0, $font_path, $code) ;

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

    function get_jpg_blob($file_path){
        $canvas = imagecreatefromjpeg($file_path);
        ob_start();
        imagepng($canvas);
        $barcode_blob = ob_get_clean();
        imagedestroy($canvas);
        return $barcode_blob;
    }

    function jpg_dip_setter($file_path){

        $imageGet = file_get_contents(PROJECT_ROOT.$file_path);
        if($imageGet){
            $imageConverted = substr_replace($imageGet, pack("cnn", 1, 300, 300), 13, 5);
            file_put_contents(PROJECT_ROOT.$file_path, $imageConverted);
        }
        return $file_path;
    }

    function barcode_zip($codes,$folder_name,$folder_file_limit=500,$qrcode=false,$item_set=false,$folder_start_number=1){

        $file_url = "";
        $array_instance = new ArrayAction();
        if (file_exists(PROJECT_ROOT."uploads/export/barcode/zip/".(new WebSiteHandShack())->customer_id)){
            (new FileAction())->deleteDirectory(PROJECT_ROOT."uploads/export/barcode/zip/".(new WebSiteHandShack())->customer_id);
        }

        $zip = new ZipArchive();
        $directory = "uploads/export/barcode/zip/".(new WebSiteHandShack())->customer_id."/".$folder_name;
        $ZipFileName = (new FileAction())->folder_maker($directory).$folder_name.".zip";
        if ($zip->open(PROJECT_ROOT.$ZipFileName, ZIPARCHIVE::CREATE | ZIPARCHIVE::OVERWRITE) !== true)
        {
            throw new Exception("Cannot Open for writing");
        }

        $total_code = count($codes);
        $folders = array($folder_start_number."to".$folder_file_limit);

        if ($item_set){
            $set_names = array();
            foreach ($codes as $item){
                $set_names[] = $item['set_qrcode'];
            }

            foreach ($array_instance->remove_empty_elements(array_unique($set_names)) as $set_name){
                $original_set_name = $set_name;
                $set_name = (new StringAction())->clear_unwanted_character($set_name);
                $zip->addEmptyDir($set_name);
                if ($set_name != 'unassigned_set'){
                    if ($qrcode){
                        $qrcode_sticker = $this->get_jpg_blob(PROJECT_ROOT.$this->item_sticker_print($original_set_name,$original_set_name));
                        $zip->addFromString( $set_name."/".$set_name.".jpg",  $qrcode_sticker);

                    }
                    else{
                        $zip->addFromString( $set_name."/".$set_name.".png",  $this->barcode_generator($original_set_name,false));

                    }
                }


                $set_items = $array_instance->filter_in_array($codes,array("set_qrcode" => $original_set_name),true,false,true);

                foreach ($set_items as $index => $set_item){
                    if ($qrcode){
                        $qrcode_sticker = $this->get_jpg_blob(PROJECT_ROOT.$this->item_sticker_print($set_item['qrcode'],$set_item['name'],$set_item['parts_number'],$set_item['rack'],$set_item['model_number']));
                        $zip->addFromString( $set_name."/".$set_item['qrcode'].".jpg",  $qrcode_sticker);


                    }
                    else{
                        $zip->addFromString( $set_name."/".$set_item['barcode'].".png",  $this->barcode_generator($set_item['barcode'],false));

                    }
                    unset($codes[$index]);
                }
            }
            $codes = array_values($codes);
        }


        if (!$item_set){
            if ($total_code > $folder_file_limit){
                $folders = array();
                $number_of_folder = ceil($total_code / $folder_file_limit);
                for ($i=$folder_start_number;$i<=$number_of_folder;$i++){
                    $folders[] = (($i * $folder_file_limit)  - $folder_file_limit + 1)."to".($i * $folder_file_limit);
                }
            }
            foreach ($folders as $folder){
                $folder_explode = explode("to",$folder);
                $zip->addEmptyDir($folder);
                for ($i=$folder_explode[0];$i<=$folder_explode[1];$i++){
//                    (new ExecutionPrintAssistant())->print_array(array(
//                        "increment" => $i,
//                        "folder_start_number" => $folder_start_number,
//                        "start" => $folder_explode[0],
//                        "end" => $folder_explode[1],
//                        "folters" => $folders,
//                        "total_code" => $total_code,
//                    ));
//                    (new ExecutionPrintAssistant())->print_array($folders);
//                    (new ExecutionPrintAssistant())->print_array($codes);
//                    (new ExecutionPrintAssistant())->print_line($i-1+$folder_start_number-1);
//
//                    break;
                    //(1 - 1) - (0 - 1)
                    // 10 - 9
                    if (isset($codes[$i - $folder_start_number])){
                        $item = $codes[$i - $folder_start_number];
                        if ($qrcode){
                            $qrcode_sticker = $this->get_jpg_blob(PROJECT_ROOT.$this->item_sticker_print($item['qrcode'],$item['name'],$item['parts_number'],$item['rack'],$item['model_number']));
                            $zip->addFromString( $folder."/".(new StringAction())->clear_unwanted_character($item['qrcode']).".jpg",  $qrcode_sticker);


                        }else{
                            $zip->addFromString( $folder."/".(new StringAction())->clear_unwanted_character($item['qrcode']).".png",  $this->barcode_generator($item['barcode'],false));

                        }
                    }

                    else{
                        break;
                    }
                }

            }
        }


        $zip->close();
        return $ZipFileName;


    }

    function qrcode_generator($code,$base_64_encoded=true,$size=300,$label_font_size=16,$label_off=false,$margin=10){
        // Create a basic QR code
        $qrCode = new QrCode($code);
        $qrCode->setSize($size);
        $qrCode->setMargin($margin);

// Set advanced options
        $qrCode->setWriterByName('png');
        $qrCode->setEncoding('UTF-8');
        $qrCode->setErrorCorrectionLevel(ErrorCorrectionLevel::HIGH());
        $qrCode->setForegroundColor(['r' => 0, 'g' => 0, 'b' => 0, 'a' => 0]);
        $qrCode->setBackgroundColor(['r' => 255, 'g' => 255, 'b' => 255, 'a' => 0]);
        if (!$label_off){
            $qrCode->setLabel($code, $label_font_size, PROJECT_ROOT.'static/app/assets/css/fonts/Roboto-Regular.ttf', LabelAlignment::CENTER());

        }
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
        if ($base_64_encoded){
            return $dataUri = $qrCode->writeDataUri();
        }
        else{
            return $dataUri = $qrCode->writeString();
        }

    }

    function sale_item_sticker_file($title,$item_code,$item_name,$rate,$quantity,$line_total,$qrcode,$destination_directory=""){

//        $company_name = "71sweing - digitCare";
//        $parts_number = "I62584125";
//        $item_name = "FIXED KNIFE T/N GARMENTS S07527001 / XL";
//        $line_total = "20000000";
//        $rate = "10000";
//        $quantity = "20";



        $font_file = PROJECT_ROOT.'static/app/assets/css/fonts/Roboto-Regular.ttf';
        $directory = $destination_directory ? $destination_directory : "uploads/export/qrcode/".(new WebSiteHandShack())->customer_id."/".(new Client())->logged_user_row_id();
        $folder = (new FileAction())->folder_maker($directory);
        $destination_file_url = $folder.(new StringAction())->clear_unwanted_character($qrcode).".jpg";
        $destination_file = PROJECT_ROOT.$folder.(new StringAction())->clear_unwanted_character($qrcode).".jpg";
        $source_file = PROJECT_ROOT.$folder."source.jpg";

        $image = imagecreate(440, 230);
        $background_color = imagecolorallocate($image, 255, 255, 255);

        imagepng($image, $source_file);
// Free up memory
        imagedestroy($image);


// Create image
        $image = new \NMC\ImageWithText\Image($source_file);

/// Company name
// Add styled text to image
        $text1 = new \NMC\ImageWithText\Text($title,1,40);
        $text1->align = 'center';
        $text1->color = '000000';
        $text1->font = $font_file;
        $text1->lineHeight = 20;
        $text1->size = 18;
        $text1->startX = 10;
        $text1->startY = 5;
        $image->addText($text1);

/// Part number
// Add styled text to image
        $text1 = new \NMC\ImageWithText\Text($item_code,1,40);
        $text1->align = 'left';
        $text1->color = '000000';
        $text1->font = $font_file;
        $text1->lineHeight = 20;
        $text1->size = 18;
        $text1->startX = 10;
        $text1->startY = 30;
        $image->addText($text1);

/// name
// Add styled text to image
        $text1 = new \NMC\ImageWithText\Text($item_name,2,25);
        $text1->align = 'left';
        $text1->color = '000000';
        $text1->font = $font_file;
        $text1->lineHeight = 20;
        $text1->size = 18;
        $text1->startX = 10;
        $text1->startY = 55;
        $image->addText($text1);


// Add another styled text to image for quantity column
        $text2 = new \NMC\ImageWithText\Text('Quantity', 1, 10);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 18;
        $text2->startX = 10;
        $text2->startY = 110;
        $image->addText($text2);

// Add another styled text to image for price column
        $text2 = new \NMC\ImageWithText\Text('Price', 1, 10);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 18;
        $text2->startX = 100;
        $text2->startY = 110;
        $image->addText($text2);

// Add another styled text to image for total price column
        $text2 = new \NMC\ImageWithText\Text('Total', 1, 10);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 18;
        $text2->startX = 180;
        $text2->startY = 110;
        $image->addText($text2);

// Add another styled text to image for horizontal line
        $text2 = new \NMC\ImageWithText\Text('...............................................................', 1, 200);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 18;
        $text2->startX = 10;
        $text2->startY = 120;
        $image->addText($text2);

// Add another styled text to image quantity
        $text2 = new \NMC\ImageWithText\Text($quantity, 1, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 18;
        $text2->startX = 10;
        $text2->startY = 140;
        $image->addText($text2);

// Add another styled text to image price
        $text2 = new \NMC\ImageWithText\Text($rate, 1, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 18;
        $text2->startX = 100;
        $text2->startY = 140;
        $image->addText($text2);

// Add another styled text to image price
        $text2 = new \NMC\ImageWithText\Text($line_total, 1, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 18;
        $text2->startX = 180;
        $text2->startY = 140;
        $image->addText($text2);


// Render image
        $image->render($destination_file);

        $barcode_base_64_blob = $this->qrcode_generator($qrcode,false,135,12);
        $logoImg = imagecreatefromstring($barcode_base_64_blob);
        $sourceImg = imagecreatefromjpeg($destination_file);

        $logoWidth = imagesx($logoImg);
        $logoHeight = imagesy($logoImg);

// Set the position of the logo relative to the top-left corner

        $logoX = 295;
        $logoY = 28;

// Merge the original image and the logo image
        imagecopy($sourceImg, $logoImg, $logoX, $logoY, 0, 0, $logoWidth, $logoHeight);

        imagejpeg($sourceImg, $destination_file, 100);

// Free up memory
        imagedestroy($sourceImg);
        imagedestroy($logoImg);

        return $destination_file_url;

    }
    function sale_item_sticker_file_2($title,$item_code,$item_name,$rate,$quantity,$line_total,$qrcode,$destination_directory=""){

//        $company_name = "71sweing - digitCare";
//        $parts_number = "I62584125";
//        $item_name = "FIXED KNIFE T/N GARMENTS S07527001 / XL";
//        $line_total = "20000000";
//        $rate = "10000";
//        $quantity = "20";



        $font_file = PROJECT_ROOT.'static/app/assets/css/fonts/Roboto-Regular.ttf';
        $directory = $destination_directory ? $destination_directory : "uploads/export/qrcode/".(new WebSiteHandShack())->customer_id."/".(new Client())->logged_user_row_id();
        $folder = (new FileAction())->folder_maker($directory);
        $destination_file_url = $folder.(new StringAction())->clear_unwanted_character($qrcode).".jpg";
        $destination_file = PROJECT_ROOT.$folder.(new StringAction())->clear_unwanted_character($qrcode).".jpg";
        $source_file = PROJECT_ROOT.$folder."source.jpg";

        $image = imagecreate(600, 300);
        $background_color = imagecolorallocate($image, 255, 255, 255);

        imagepng($image, $source_file);
// Free up memory
        imagedestroy($image);


// Create image
        $image = new \NMC\ImageWithText\Image($source_file);

/// Company name
// Add styled text to image
        $text1 = new \NMC\ImageWithText\Text($title,1,45);
        $text1->align = 'center';
        $text1->color = '000000';
        $text1->font = $font_file;
        $text1->lineHeight = 25;
        $text1->size = 25;
        $text1->startX = 10;
        $text1->startY = 5;
        $image->addText($text1);

/// Part number
// Add styled text to image
        $text1 = new \NMC\ImageWithText\Text($item_code,1,40);
        $text1->align = 'left';
        $text1->color = '000000';
        $text1->font = $font_file;
        $text1->lineHeight = 25;
        $text1->size = 25;
        $text1->startX = 10;
        $text1->startY = 35;
        $image->addText($text1);

/// name
// Add styled text to image
        $text1 = new \NMC\ImageWithText\Text($item_name,2,25);
        $text1->align = 'left';
        $text1->color = '000000';
        $text1->font = $font_file;
        $text1->lineHeight = 25;
        $text1->size = 25;
        $text1->startX = 10;
        $text1->startY = 60;
        $image->addText($text1);


// Add another styled text to image for quantity column
        $text2 = new \NMC\ImageWithText\Text('Quantity', 1, 10);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 25;
        $text2->size = 25;
        $text2->startX = 10;
        $text2->startY = 130;
        $image->addText($text2);

// Add another styled text to image for price column
        $text2 = new \NMC\ImageWithText\Text('Price', 1, 10);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 25;
        $text2->size = 25;
        $text2->startX = 130;
        $text2->startY = 130;
        $image->addText($text2);

// Add another styled text to image for total price column
        $text2 = new \NMC\ImageWithText\Text('Total', 1, 10);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 25;
        $text2->size = 25;
        $text2->startX = 240;
        $text2->startY = 130;
        $image->addText($text2);

// Add another styled text to image for horizontal line
        $text2 = new \NMC\ImageWithText\Text('..................................................', 1, 200);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 25;
        $text2->size = 25;
        $text2->startX = 10;
        $text2->startY = 150;
        $image->addText($text2);

// Add another styled text to image quantity
        $text2 = new \NMC\ImageWithText\Text($quantity, 1, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 25;
        $text2->startX = 10;
        $text2->startY = 190;
        $image->addText($text2);

// Add another styled text to image price
        $text2 = new \NMC\ImageWithText\Text($rate, 1, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 25;
        $text2->startX = 130;
        $text2->startY = 190;
        $image->addText($text2);

// Add another styled text to image price
        $text2 = new \NMC\ImageWithText\Text($line_total, 1, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 25;
        $text2->startX = 240;
        $text2->startY = 190;
        $image->addText($text2);


// Render image
        $image->render($destination_file);

        $barcode_base_64_blob = $this->qrcode_generator($qrcode,false,180,12);
        $logoImg = imagecreatefromstring($barcode_base_64_blob);
        $sourceImg = imagecreatefromjpeg($destination_file);

        $logoWidth = imagesx($logoImg);
        $logoHeight = imagesy($logoImg);

// Set the position of the logo relative to the top-left corner

        $logoX = 400;
        $logoY = 40;

// Merge the original image and the logo image
        imagecopy($sourceImg, $logoImg, $logoX, $logoY, 0, 0, $logoWidth, $logoHeight);

        imagejpeg($sourceImg, $destination_file, 100);

// Free up memory
        imagedestroy($sourceImg);
        imagedestroy($logoImg);

        return $destination_file_url;

    }
    function sale_item_sticker_file_4($title,$item_code,$item_name,$rate,$quantity,$line_total,$qrcode,$destination_directory=""){

//        $company_name = "71sweing - digitCare";
//        $parts_number = "I62584125";
//        $item_name = "FIXED KNIFE T/N GARMENTS S07527001 / XL";
//        $line_total = "20000000";
//        $rate = "10000";
//        $quantity = "20";



        $font_file = PROJECT_ROOT.'static/app/assets/css/fonts/Roboto-Regular.ttf';
        $directory = $destination_directory ? $destination_directory : "uploads/export/qrcode/".(new WebSiteHandShack())->customer_id."/".(new Client())->logged_user_row_id();
        $folder = (new FileAction())->folder_maker($directory);
        $destination_file_url = $folder.(new StringAction())->clear_unwanted_character($qrcode).".jpg";
        $destination_file = PROJECT_ROOT.$folder.(new StringAction())->clear_unwanted_character($qrcode).".jpg";
        $source_file = PROJECT_ROOT.$folder."source.jpg";

        $image = imagecreate(1200, 600);
        $background_color = imagecolorallocate($image, 255, 255, 255);

        imagepng($image, $source_file);
// Free up memory
        imagedestroy($image);


// Create image
        $image = new \NMC\ImageWithText\Image($source_file);

/// Company name
// Add styled text to image
        $text1 = new \NMC\ImageWithText\Text($title,1,45);
        $text1->align = 'center';
        $text1->color = '000000';
        $text1->font = $font_file;
        $text1->lineHeight = 50;
        $text1->size = 50;
        $text1->startX = 10;
        $text1->startY = 5;
        $image->addText($text1);

/// Part number
// Add styled text to image
        $text1 = new \NMC\ImageWithText\Text($item_code,1,40);
        $text1->align = 'left';
        $text1->color = '000000';
        $text1->font = $font_file;
        $text1->lineHeight = 50;
        $text1->size = 50;
        $text1->startX = 10;
        $text1->startY = 35;
        $image->addText($text1);

/// name
// Add styled text to image
        $text1 = new \NMC\ImageWithText\Text($item_name,2,30);
        $text1->align = 'left';
        $text1->color = '000000';
        $text1->font = $font_file;
        $text1->lineHeight = 50;
        $text1->size = 50;
        $text1->startX = 10;
        $text1->startY = 80;
        $image->addText($text1);


// Add another styled text to image for quantity column
        $text2 = new \NMC\ImageWithText\Text('Quantity', 1, 10);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 50;
        $text2->size = 50;
        $text2->startX = 10;
        $text2->startY = 200;
        $image->addText($text2);

// Add another styled text to image for price column
        $text2 = new \NMC\ImageWithText\Text('Price', 1, 10);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 50;
        $text2->size = 50;
        $text2->startX = 250;
        $text2->startY = 200;
        $image->addText($text2);

// Add another styled text to image for total price column
        $text2 = new \NMC\ImageWithText\Text('Total', 1, 10);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 50;
        $text2->size = 50;
        $text2->startX = 500;
        $text2->startY = 200;
        $image->addText($text2);

// Add another styled text to image for horizontal line
        $text2 = new \NMC\ImageWithText\Text('.........................................................', 1, 200);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 50;
        $text2->size = 50;
        $text2->startX = 10;
        $text2->startY = 220;
        $image->addText($text2);

// Add another styled text to image quantity
        $text2 = new \NMC\ImageWithText\Text($quantity, 1, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 50;
        $text2->startX = 10;
        $text2->startY = 300;
        $image->addText($text2);

// Add another styled text to image price
        $text2 = new \NMC\ImageWithText\Text($rate, 1, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 50;
        $text2->startX = 250;
        $text2->startY = 300;
        $image->addText($text2);

// Add another styled text to image price
        $text2 = new \NMC\ImageWithText\Text($line_total, 1, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 50;
        $text2->startX = 500;
        $text2->startY = 300;
        $image->addText($text2);


// Render image
        $image->render($destination_file);

        $barcode_base_64_blob = $this->qrcode_generator($qrcode,false,350,40);
        $logoImg = imagecreatefromstring($barcode_base_64_blob);
        $sourceImg = imagecreatefromjpeg($destination_file);

        $logoWidth = imagesx($logoImg);
        $logoHeight = imagesy($logoImg);

// Set the position of the logo relative to the top-left corner

        $logoX = 800;
        $logoY = 80;

// Merge the original image and the logo image
        imagecopy($sourceImg, $logoImg, $logoX, $logoY, 0, 0, $logoWidth, $logoHeight);

        imagejpeg($sourceImg, $destination_file, 100);

// Free up memory
        imagedestroy($sourceImg);
        imagedestroy($logoImg);

        return $destination_file_url;

    }

    function sale_item_sticker_file_3($title,$item_code,$item_name,$rate,$quantity,$line_total,$qrcode,$destination_directory=""){

//        $company_name = "71sweing - digitCare";
//        $parts_number = "I62584125";
//        $item_name = "FIXED KNIFE T/N GARMENTS S07527001 / XL";
//        $line_total = "20000000";
//        $rate = "10000";
//        $quantity = "20";



        $font_file = PROJECT_ROOT.'static/app/assets/css/fonts/Roboto-Regular.ttf';
        $directory = $destination_directory ? $destination_directory : "uploads/export/qrcode/".(new WebSiteHandShack())->customer_id."/".(new Client())->logged_user_row_id();
        $folder = (new FileAction())->folder_maker($directory);
        $destination_file_url = $folder.(new StringAction())->clear_unwanted_character($qrcode).".jpg";
        $destination_file = PROJECT_ROOT.$folder.(new StringAction())->clear_unwanted_character($qrcode).".jpg";
        $source_file = PROJECT_ROOT.$folder."source.jpg";

        $image = imagecreate(144, 79);
        $background_color = imagecolorallocate($image, 255, 255, 255);

        imagepng($image, $source_file);
// Free up memory
        imagedestroy($image);


// Create image
        $image = new \NMC\ImageWithText\Image($source_file);

/// Company name
// Add styled text to image
        $text1 = new \NMC\ImageWithText\Text($title,1,35);
        $text1->align = 'center';
        $text1->color = '000000';
        $text1->font = $font_file;
        $text1->lineHeight = 6;
        $text1->size = 6;
        $text1->startX = 5;
        $text1->startY = 5;
        $image->addText($text1);

/// Part number
// Add styled text to image
        $text1 = new \NMC\ImageWithText\Text($item_code,1,40);
        $text1->align = 'left';
        $text1->color = '000000';
        $text1->font = $font_file;
        $text1->lineHeight = 6;
        $text1->size = 6;
        $text1->startX = 5;
        $text1->startY = 15;
        $image->addText($text1);

/// name
// Add styled text to image
        $text1 = new \NMC\ImageWithText\Text($item_name,2,22);
        $text1->align = 'left';
        $text1->color = '000000';
        $text1->font = $font_file;
        $text1->lineHeight = 6;
        $text1->size = 6;
        $text1->startX = 5;
        $text1->startY = 25;
        $image->addText($text1);


// Add another styled text to image for quantity column
        $text2 = new \NMC\ImageWithText\Text('Quantity', 1, 10);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 6;
        $text2->size = 6;
        $text2->startX = 5;
        $text2->startY = 45;
        $image->addText($text2);

// Add another styled text to image for price column
        $text2 = new \NMC\ImageWithText\Text('Price', 1, 10);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 6;
        $text2->size = 6;
        $text2->startX = 35;
        $text2->startY = 45;
        $image->addText($text2);

// Add another styled text to image for total price column
        $text2 = new \NMC\ImageWithText\Text('Total', 1, 10);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 6;
        $text2->size = 6;
        $text2->startX = 65;
        $text2->startY = 45;
        $image->addText($text2);

// Add another styled text to image for horizontal line
        $text2 = new \NMC\ImageWithText\Text('.............................................', 1, 200);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 6;
        $text2->size = 6;
        $text2->startX = 5;
        $text2->startY = 50;
        $image->addText($text2);

// Add another styled text to image quantity
        $text2 = new \NMC\ImageWithText\Text($quantity, 1, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 6;
        $text2->size = 6;
        $text2->startX = 5;
        $text2->startY = 60;
        $image->addText($text2);

// Add another styled text to image price
        $text2 = new \NMC\ImageWithText\Text($rate, 1, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 6;
        $text2->size = 6;
        $text2->startX = 35;
        $text2->startY = 60;
        $image->addText($text2);

// Add another styled text to image price
        $text2 = new \NMC\ImageWithText\Text($line_total, 1, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 6;
        $text2->size = 6;
        $text2->startX = 65;
        $text2->startY = 60;
        $image->addText($text2);


// Render image
        $image->render($destination_file);

        $barcode_base_64_blob = $this->qrcode_generator($qrcode,false,60,4,false,2);
        $logoImg = imagecreatefromstring($barcode_base_64_blob);
        $sourceImg = imagecreatefromjpeg($destination_file);

        $logoWidth = imagesx($logoImg);
        $logoHeight = imagesy($logoImg);

// Set the position of the logo relative to the top-left corner

        $logoX = 95;
        $logoY = 15;

// Merge the original image and the logo image
        imagecopy($sourceImg, $logoImg, $logoX, $logoY, 0, 0, $logoWidth, $logoHeight);

        imagejpeg($sourceImg, $destination_file, 100);

// Free up memory
        imagedestroy($sourceImg);
        imagedestroy($logoImg);

        return $destination_file_url;

    }


    function item_sticker_print($item_code,$item_name,$parts_number="",$rack="",$model=""){

        if (file_exists(PROJECT_ROOT."uploads/export/qrcode/".(new WebSiteHandShack())->customer_id."/".(new Client())->logged_user_row_id())){
            (new FileAction())->deleteDirectory(PROJECT_ROOT."uploads/export/qrcode/".(new WebSiteHandShack())->customer_id."/".(new Client())->logged_user_row_id());
        }

        $font_file = PROJECT_ROOT.'static/app/assets/css/fonts/Roboto-Regular.ttf';
        $directory = "uploads/export/qrcode/".(new WebSiteHandShack())->customer_id."/".(new Client())->logged_user_row_id();
        $folder = (new FileAction())->folder_maker($directory);

        $destination_file_url = $folder.(new StringAction())->clear_unwanted_character($item_code).".jpg";
        $destination_file = PROJECT_ROOT.$folder.(new StringAction())->clear_unwanted_character($item_code).".jpg";

        $source_file = PROJECT_ROOT.$folder."source.jpg";

        $image = imagecreate(440, 230);
        $background_color = imagecolorallocate($image, 255, 255, 255);

        imagepng($image, $source_file);
// Free up memory
        imagedestroy($image);


// Create image
        $image = new \NMC\ImageWithText\Image($source_file);

/// Part number
// Add styled text to image
        $text1 = new \NMC\ImageWithText\Text($parts_number,1,50);
        $text1->align = 'left';
        $text1->color = '000000';
        $text1->font = $font_file;
        $text1->lineHeight = 20;
        $text1->size = 18;
        $text1->startX = 10;
        $text1->startY = 25;
        $image->addText($text1);

/// name
// Add styled text to image
        $text1 = new \NMC\ImageWithText\Text($item_name,3,23);
        $text1->align = 'left';
        $text1->color = '000000';
        $text1->font = $font_file;
        $text1->lineHeight = 20;
        $text1->size = 18;
        $text1->startX = 10;
        $text1->startY = 50;
        $image->addText($text1);


// Add another styled text to image for quantity column
        $text2 = new \NMC\ImageWithText\Text('Rack', 1, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 18;
        $text2->startX = 10;
        $text2->startY = 125;
        $image->addText($text2);

// Add another styled text to image for price column
        $text2 = new \NMC\ImageWithText\Text('Code', 1, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 18;
        $text2->startX = 150;
        $text2->startY = 125;
        $image->addText($text2);

// Add another styled text to image for horizontal line
        $text2 = new \NMC\ImageWithText\Text('..................................................................', 1, 200);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 14;
        $text2->startX = 10;
        $text2->startY = 135;
        $image->addText($text2);

// Add another styled text to image quantity
        $text2 = new \NMC\ImageWithText\Text($rack, 3, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 18;
        $text2->startX = 10;
        $text2->startY = 155;
        $image->addText($text2);

// Add another styled text to image price
        $text2 = new \NMC\ImageWithText\Text($model, 3, 15);
        $text2->align = 'left';
        $text2->color = '000000';
        $text2->font = $font_file;
        $text2->lineHeight = 20;
        $text2->size = 18;
        $text2->startX = 150;
        $text2->startY = 155;
        $image->addText($text2);



// Render image
        $image->render($destination_file);

        $barcode_base_64_blob = $this->qrcode_generator($item_code,false,145,12);
        $logoImg = imagecreatefromstring($barcode_base_64_blob);
        $sourceImg = imagecreatefromjpeg($destination_file);

        $logoWidth = imagesx($logoImg);
        $logoHeight = imagesy($logoImg);

// Set the position of the logo relative to the top-left corner

        $logoX = 280;
        $logoY = 10;

// Merge the original image and the logo image
        imagecopy($sourceImg, $logoImg, $logoX, $logoY, 0, 0, $logoWidth, $logoHeight);

        imagejpeg($sourceImg, $destination_file, 100);

// Free up memory
        imagedestroy($sourceImg);
        imagedestroy($logoImg);

        return $destination_file_url;

    }


}