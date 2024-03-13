<?php
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods:  POST, GET');
    define("PROJECT_ROOT",__DIR__."/");
    require_once('controllers/packages/vendor/autoload.php');

    use Mike42\Escpos\PrintConnectors\RawbtPrintConnector;
    use Mike42\Escpos\Printer;
    use Mike42\Escpos\EscposImage;
    use Mike42\Escpos\PrintConnectors\FilePrintConnector;
    use Mike42\Escpos\CapabilityProfile;
    use Mike42\Escpos\PrintConnectors\DummyPrintConnector;
    use Mike42\Escpos\PrintConnectors\CupsPrintConnector;
    use Mike42\Escpos\PrintConnectors\NetworkPrintConnector;
    use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

//    $assistant = new CommonAssistant();
    $debugger = new Debugger();
    $bluetooth_printer = false;

    if (isset($_REQUEST['order_info'])){
        $order_info = json_decode($_REQUEST['order_info'],true);
        $branch_info = json_decode($_REQUEST['branch_info'],true);

        $settings = json_decode($_REQUEST['settings'],true);
        $user_settings = json_decode($_REQUEST['user_settings'],true);

        $paper_size = $user_settings['pos_print']['paper_size'];
        $printer_type = $user_settings['pos_print']['printer_type'];
        $printer_value = $user_settings['pos_print']['printer_value'];

        $sale_order_print = $_REQUEST['sale_order_print'] ?? 0;
        if ($order_info){

            $column_format = array();
            /// paper size 80 mm column format character length is 48
            if ($paper_size >= 80){
                $column_format = array(
                "sl" => array(
                    "width" => 3,
                    "pad_align" => STR_PAD_RIGHT
                ),
                "name" => array(
                    "width" => 18,
                    "pad_align" => STR_PAD_RIGHT
                ),
                "rate" => array(
                    "width" => 11,
                    "pad_align" => STR_PAD_RIGHT
                ),
                "quantity" => array(
                    "width" => 5,
                    "pad_align" => STR_PAD_RIGHT
                ),
                "line_total" => array(
                    "width" => 11,
                    "pad_align" => STR_PAD_LEFT
                ),
                );
            }
            /// paper size 48 mm column format character length is 32
            else{
                $column_format = array(
                    "name" => array(
                        "width" => 18,
                        "pad_align" => STR_PAD_RIGHT
                    ),
                    "quantity" => array(
                        "width" => 3,
                        "pad_align" => STR_PAD_RIGHT
                    ),
                    "line_total" => array(
                        "width" => 11,
                        "pad_align" => STR_PAD_LEFT
                    ),
                );
            }

            $item_line_maker = new TableRowMaker($column_format);
            try{
                /* Fill in your own connector here */
                $profile = CapabilityProfile::load("simple");

                /* Fill in your own connector here */
                $connector = null;
                if (isset($_REQUEST['download'])){
                    $connector = new DummyPrintConnector();
                }
                else{
                    if ($printer_type == "cups"){
                        $connector = new CupsPrintConnector($printer_value);
                    }
                    elseif($printer_type == "mobile_bluetooth"){
                        $connector = new RawbtPrintConnector();
                    }
                    elseif($printer_type == "network"){
                        $connector = new NetworkPrintConnector($printer_value, 9100);
                    }
                    elseif($printer_type == "linux_usb"){
                        $connector = new FilePrintConnector($printer_value);
                    }
                    elseif($printer_type == "windows_usb" or $printer_type == "windows_lpt" or $printer_type == "smb"){
                        $connector = new WindowsPrintConnector($printer_value);
                    }
                    elseif($printer_type == "windows_usb"){
                        $connector = new WindowsPrintConnector("LPT1");
                    }
                    else{
                        $debugger->add_error("Unknown printer type");
                    }
                }
                if ($debugger->issue_found()){
                    return $debugger;
                }

                $printer = null;
                if ($printer_type == "mobile_bluetooth"){
                    $printer = new Printer($connector, $profile);
                    $bluetooth_printer = true;
                }
                else{
                    $printer = new Printer($connector);
                }


                /* Information for the receipt */
                $items = array();
                foreach ($order_info['items'] as $index => $order_item){
                    if ($settings['item_additional_fields']['size']['document_view']){
                        $order_item['name'] .= " - " . $order_item['size'];
                    }

                    if ($settings['item_additional_fields']['inventory_type']['document_view']){
                        $order_item['name'] .= " - " . $order_item['inventory_type'];
                    }

                    if ($paper_size >= 80){
                        $items[] = $item_line_maker->item(array(
                            "sl" => $index + 1,
                            "name" => $order_item['name'],
                            "rate" => $order_item['rate'],
                            "quantity" => $order_item['quantity'],
                            "line_total" => $order_item['line_total'],
                        ));
                    }
                    else{
                        $items[] = $item_line_maker->item(array(
                            "name" => $order_item['name'],
                            "quantity" => $order_item['quantity'],
                            "line_total" => $order_item['line_total'],
                        ));
                    }

                }

                /* Start the printer */
                if ($settings['pos_print_view']['image'] and $settings['pos_print_view']['logo_switch']){

                    $server_file_name = "";

                    if (
                        strlen(strpos($settings['pos_print_view']['image'], "http://"))
                        or
                        strlen(strpos($settings['pos_print_view']['image'], "https://"))
                    ){
                        $server_file_name = $settings['pos_print_view']['image'];
                    }
                    else{
                        $server_file_name = $_REQUEST['server']."/".$settings['pos_print_view']['image'];
                    }

                    $local_file_location = PROJECT_ROOT.(new FileAction())->folder_maker("uploads/pos").pathinfo($server_file_name, PATHINFO_BASENAME);

                    if (!file_exists($local_file_location)){
                        copy($server_file_name, $local_file_location);
                    }

                    $logo = EscposImage::load($local_file_location, false);


                    $printer -> setJustification(Printer::JUSTIFY_CENTER);
                    /* Print top logo */
                    if ($profile->getSupportsGraphics()) {
                        $printer->graphics($logo);
                    }
                    if ($profile->getSupportsBitImageRaster() && !$profile->getSupportsGraphics()) {
                        $printer->bitImage($logo);
                    }
                    $printer->feed();
                }



                /* Name of branch */
                $printer -> selectPrintMode(Printer::MODE_DOUBLE_WIDTH);
                $printer -> text($settings['company_name']."\n");
                $printer->feed();
                $printer -> selectPrintMode();

                /// invoice and user info
                $printer->setJustification();

                if (!$sale_order_print){
                    $printer -> text("Invoice no: ".$order_info['member_id']."\n");
                    $printer -> text("Customer: ".$order_info['receiver_company_name']."\n");
                }
                else{
                    $printer -> text("Order no: ".$order_info['member_id']."\n");
                    $printer -> text("Store: ".$order_info['receiver_company_name']."\n");
                }



                if ($settings['multiple_branch']){
                    if ($branch_info){
                        $printer -> text("".$branch_info['name']."\n");
                    }
                }

                if ($branch_info){
                    $printer -> text("Address: ".$branch_info['address']."\n");
                    $printer -> text("Phone: ".$branch_info['contact_number']."\n");
                }

                /* Title of receipt */
                $printer -> setJustification(Printer::JUSTIFY_CENTER);
                $printer -> setEmphasis(true);
                if (!$sale_order_print){
                    $printer -> text("==".strtoupper('Sale')."==\n");
                }
                else{
                    $printer -> text("==".strtoupper('Order')."==\n");
                }

                $printer -> setEmphasis(false);

                /* Items */
                $printer -> setJustification();
                $items_heading_row = array();
                if ($paper_size >= 80){
                    $items_heading_row = array(
                        "sl" => "SL",
                        "name" => "Item",
                        "rate" => "Rate",
                        "quantity" => "QNT",
                        "line_total" => "Amount",
                    );
                }
                else{
                    $items_heading_row = array(
                        "name" => "Item",
                        "quantity" => "QNT",
                        "line_total" => "Amount",
                    );
                }



                $heading_lines = $item_line_maker->item($items_heading_row);
                $printer->text($item_line_maker->devider_line("-",$paper_size)."\n");

                $printer -> setEmphasis(true);
                foreach ($heading_lines as $text){
                    $printer -> text($text."\n");
                }
                $printer -> setEmphasis(false);
                $printer->initialize(); // reset
                if ($items){
                    $printer->text($item_line_maker->devider_line("-",$paper_size)."\n");
                }

                foreach ($items as $item_lines) {
                    foreach ($item_lines as $line_text){
                        $printer -> text($line_text."\n");
                    }
                    $printer->text($item_line_maker->devider_line("-",$paper_size)."\n");

                }



                $actual_total = new PosPrintItem('Total', $order_info['actual_total_price'],false,$paper_size);
                $total_vat = new PosPrintItem('Vat', $order_info['total_vat'],false,$paper_size);
                $discount = new PosPrintItem('Discount', $order_info['flat_discount'],false,$paper_size);
                $bonus_total = new PosPrintItem('Promo discount', $order_info['bonus_total'],false,$paper_size);
                $net_payable_amount = new PosPrintItem('Payable', $order_info['net_payable_amount'],false,$paper_size);
                $balance_due = new PosPrintItem('Balance due', $order_info['payment_amount'],false,$paper_size);

                /* Date is kept the same for testing */
                $date = date('l jS \of F Y h:i:s A');

                $printer -> setEmphasis(true);
                $printer -> text($actual_total);
                $printer -> setEmphasis(false);

                /* Tax and total */
                if ($order_info['total_vat'] > 0){
                    $printer -> text($total_vat);
                }
                if ($order_info['bonus_total'] > 0){
                    $printer -> text($bonus_total);
                }
                if ($order_info['flat_discount'] > 0){
                    $printer -> text($discount);
                }

                $printer->text($item_line_maker->devider_line("-",$paper_size)."\n");
                $printer -> setEmphasis(true);
                $printer -> text($net_payable_amount);
                $printer -> setEmphasis(false);

                if (!$sale_order_print){

                    $payment_account_names = array();
                    foreach ($order_info['payments'] as $payment){
                        $payment_account_names[] = $payment['account_name'];
                    }

                    $printer -> text($balance_due);
                    $printer -> text("Payment by: ".join(", ",$payment_account_names)."\n");
                }


                /* Footer */
                $printer -> setJustification(Printer::JUSTIFY_LEFT);
                $item_discounts = (new ArrayAction())->query_in_array($order_info['items'],array(
                    "bonus_amount" => 0
                ),true,'>');

                if ($item_discounts){
                    $printer -> setJustification(Printer::JUSTIFY_CENTER);
                    $printer -> text("::Item discounts:: \n");
                    $printer -> setJustification();
                    $printer->text($item_line_maker->devider_line("-",$paper_size)."\n");
                    foreach ($item_discounts as $item){
                        $info = new PosPrintItem($item['name'] . ($item['bonus_quantity'] > 0 ? ' (free) ' : ' (save)'), $item['bonus_quantity'] > 0 ? $item['bonus_quantity'] : $item['bonus_amount'],false,$paper_size);
                        $printer->text($info);
                        $printer->text($item_line_maker->devider_line("-",$paper_size)."\n");
                    }
                }


                /*notes*/
    //        $printer -> setJustification(Printer::JUSTIFY_CENTER);
                $pos_print_notes = $settings['pos_print_view']['notes'];
                if ($pos_print_notes){
                    foreach ($pos_print_notes as $note){
                        $printer -> text($note."\n");
                    }
                    $printer->feed();
                }

                $printer -> setJustification(Printer::JUSTIFY_CENTER);
                $printer -> text($date . "\n");
                $printer->feed();

                /* Cut the receipt and open the cash drawer */
                $printer -> cut();
                $printer -> pulse();

                if (isset($_REQUEST['download'])){
                    // Get the data out as a string
                    $data = $connector -> getData();
                    /// make a bin file for print preview manually
                    /*
                     * Enable imagick extension for php
                     *
                     * Download escpos-tools for Generate preview
                     * To install from source:
                        git clone https://github.com/receipt-print-hq/escpos-tools
                        cd escpos-tools
                        composer install

                        go to escpos-tools directory
                        preview.bin extract to escpos-tools directory
                        and then execute
                        php esc2html.php preview.bin > output.html

                     * */


                    $local_file_location = PROJECT_ROOT.(new FileAction())->folder_maker("uploads/print")."preview.bin";
                    file_put_contents($local_file_location,$data);
                    echo $data;
                }

                $printer -> close();
            }catch (Exception $exception){
                $debugger->add_error("Couldn't print to this printer: " . $exception -> getMessage());
            }



        }
        else{
            $debugger->add_message("Order info empty");
        }


    }
    else{
        $debugger->add_message("Order info undefined");
    }

    if (!$bluetooth_printer){
        echo json_encode($debugger);
    }



?>