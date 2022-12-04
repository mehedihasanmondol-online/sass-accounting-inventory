<?php
$software_title = "";
$software_favicon = "";
require_once "define.php";

$software_title = $software_info['title'];
$software_favicon = $software_info['favicon'];
if ($_SERVER['SERVER_NAME'] != "localhost"){
    $https = $software_info['https'];
    if ($https){
        $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
        if ($protocol == "http"){
            $https_url = "https". "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
            header("location:$https_url");
        }
    }
}


?>

<!doctype html>
<html lang=" en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="initial-scale=1.0,maximum-scale=2.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Remove Tap Highlight on Windows Phone IE -->
    <meta name="msapplication-tap-highlight" content="no"/>
    <title><?php echo $software_title ?></title>
    <link rel="icon" href="<?php echo $software_favicon ?>">

    <link href='http://fonts.googleapis.com/css?family=Roboto:300,400,500' rel='stylesheet' type='text/css'>

    <style>
        .text-center{
            text-align: center;
        }


        .display-block{
            display: block;
        }
        th{
            text-align: left;
        }
        .items td,.items th,.items{
            border: 1px solid;
        }
        .items{
            border-collapse: collapse;
        }
        .text-right{
            text-align: right;
        }
    </style>
</head>
<body>
    <?php
        $sale_order_print = $_REQUEST['sale_order_print'] ?? 0;
        $setting_instance->update_required_document_property();
        $setting_instance->update_item_additional_fields_property();
        $setting_instance->set_manufacture_item_additional_field();
        $settings = $software_info;

        if($sale_order_print){
            $print_data = (new PosSaleOrder($setting_instance->assistant->crud->connection))->get_print_data($_REQUEST['document_id'] ?? '')->data;

        }
        else{
            $print_data = (new PosOrder($setting_instance->assistant->crud->connection))->get_print_data($_REQUEST['document_id'] ?? '')->data;

        }

        if ($print_data){

            $order_info = $print_data['order_info'];
            $branch_info = $print_data['branch_info'];

            $settings = $print_data['settings'];
            $user_settings = $print_data['user_settings'];

            $paper_size = $user_settings['pos_print']['paper_size'];
            $printer_type = $user_settings['pos_print']['printer_type'];
            $printer_value = $user_settings['pos_print']['printer_value'];

    ?>


    <div class="text-center">
        <?php
        if($settings['pos_print_view']['image'] and $settings['pos_print_view']['logo_switch']){
            ?>
        <img src="<?php echo $settings['pos_print_view']['image']; ?>" height="100px">
        <?php } ?>

        <h3><?php echo $settings['company_name'] ?></h3>

    </div>

    <?php if (!$sale_order_print){?>
    <div>Invoice no:<?php echo $order_info['member_id'] ?></div>
    <div>Customer: <?php echo $order_info['receiver_company_name'] ?></div>
    <?php } else{?>
                <div>Order:<?php echo $order_info['member_id'] ?></div>
                <div>Store: <?php echo $order_info['receiver_company_name'] ?></div>

            <?php } ?>

    <?php
    if($settings['multiple_branch']){
        ?>
        <div><?php echo $branch_info['name']; ?></div>
    <?php } ?>

    <div>Address: <?php echo $branch_info['address']; ?></div>
    <div>Phone: <?php echo $branch_info['contact_number']; ?></div>


    <div class="text-center">
        <?php if (!$sale_order_print){?>
        == SALE ==
        <?php } else{?>
            == Order ==
        <?php } ?>
        <br>
        <br>
    </div>

    <table width="100%" class="items">
        <tr class="uk-text-left">
            <th>Sl</th>
            <th>Item</th>
            <th class="text-right">Price</th>
            <th class="text-right">Quantity</th>
            <?php if ($software_info['invoice_optional_inputs']['vat'] and $software_info['invoice_optional_inputs']['vat_type'] == 'item'){?>
            <th class="text-right">Vat</th>
            <?php } ?>
            <th class="text-right">Total</th>
        </tr>
        <?php foreach ($order_info['items'] as $index => $item){?>
        <tr >
            <td>
                <?php echo $index + 1; ?>.
            </td>
            <td>
                <?php
                echo $item['name'];
                if ($setting_instance->item_additional_fields['size']['document_view']) {
                    echo " - " . $item['size'];
                }
                if ($setting_instance->item_additional_fields['inventory_type']['document_view']) {
                    echo " - " . $item['inventory_type'];
                }

                ?>

            </td>
            <td class="text-right"><?php echo $item['rate']; ?> <?php echo $software_info['currency']; ?></td>
            <td class="text-right">
                <?php echo $item['quantity']; ?>

                <?php
                if (!$setting_instance->item_additional_fields['size']){
                    echo $item['unit_name'];
                }

                ?>

            </td>
            <?php if ($software_info['invoice_optional_inputs']['vat'] and $software_info['invoice_optional_inputs']['vat_type'] == 'item'){?>
                <td class="text-right"><?php echo $item['flat_vat']; ?> <?php echo $software_info['currency']; ?></td>
            <?php } ?>
            <td class="text-right"><?php echo $item['line_total']; ?> <?php echo $software_info['currency']; ?></td>

        </tr>
        <?php } ?>
    </table>

    <p class="uk-text-center pos-border-heading">
        <span>Summary</span>
    </p>
    <table width="100%">
        <tr>
            <th>Total</th>
            <th>:</th>
            <th class="text-right"><?php echo $order_info['actual_total_price']; ?> <?php echo $software_info['currency']; ?></th>
        </tr>
        <?php if ($order_info['total_vat'] > 0){ ?>
        <tr>
            <th >Vat</th>
            <th>:</th>
            <th class="text-right"><?php echo $order_info['total_vat']; ?> <?php echo $software_info['currency']; ?></th>
        </tr>
        <?php } ?>

        <?php if ($order_info['flat_discount'] > 0){ ?>
            <tr>
                <th>Discount</th>
                <th>:</th>
                <th class="text-right"><?php echo $order_info['flat_discount']; ?> <?php echo $software_info['currency']; ?></th>
            </tr>
        <?php } ?>

        <?php if ($order_info['bonus_total'] > 0){ ?>
        <tr>
            <th >Promotional discount</th>
            <th>:</th>
            <th class="text-right"><?php echo $order_info['bonus_total']; ?> <?php echo $software_info['currency']; ?></th>
        </tr>
        <?php } ?>


        <tr>
            <th>Net payable amount</th>
            <th>:</th>
            <th class="text-right"><?php echo $order_info['net_payable_amount']; ?> <?php echo $software_info['currency']; ?></th>
        </tr>
        <?php if (!$sale_order_print){ ?>
        <tr>
            <th>Balance due</th>
            <th>:</th>
            <th class="text-right"><?php echo $order_info['payment_amount']; ?> <?php echo $software_info['currency']; ?></th>
        </tr>
        <tr>
            <th>Payment by</th>
            <th>:</th>
            <th class="text-right">
                <?php
                $payment_account_names = array();
                foreach ($order_info['payments'] as $payment){
                    $payment_account_names[] = $payment['account_name'];
                }
                echo join(", ",$payment_account_names);
                ?>
            </th>
        </tr>
        <?php } ?>



    </table>

    <?php
        $item_discounts = (new ArrayAction())->query_in_array($order_info['items'],array(
            "bonus_amount" => 0
        ),true,'>');

        if ($item_discounts){

    ?>

    <p class="text-center pos-border-heading">
        <span>::Item discounts::</span>
    </p>
    <table width="100%">
        <tr class="uk-text-left">
            <th>Sl</th>
            <th>Item</th>
            <th class="text-right">Price</th>

        </tr>
        <?php foreach ($item_discounts as $index => $item){?>
        <tr class="uk-text-left">
            <td><?php echo $index + 1; ?></td>
            <td>
                <?php
                echo $item['name'];
                if ($setting_instance->item_additional_fields['size']) {
                    echo " - " . $item['size'];
                }
                if ($setting_instance->item_additional_fields['inventory_type']) {
                    echo " - " . $item['inventory_type'];
                }

                echo ($item['bonus_quantity'] > 0 ? ' (free) ' : '(save)');

                ?>
            </td>
            <td class="text-right">
                <?php
                    echo $item['bonus_quantity'] > 0 ? $item['bonus_quantity'].' '.$item['unit_name'] : $item['bonus_amount'].' '.$setting_instance->currency;
                ?>
            </td>

        </tr>
        <?php } ?>



    </table>
    <?php } ?>
            <hr>

    <?php
    $pos_print_notes = $settings['pos_print_view']['notes'];
    if ($pos_print_notes){
        foreach ($pos_print_notes as $note){

    ?>
        <div><?php echo $note; ?></div>
        <?php } }?>

            <div class="text-center"><?php echo date('l jS \of F Y h:i:s A'); ?></div>


    <?php } else{?>
    <h1>Document not found!</h1>
    <?php } ?>


</body>
</html>