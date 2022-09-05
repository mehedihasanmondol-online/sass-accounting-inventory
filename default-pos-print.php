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
        $setting_instance->update_item_additional_fields_property();
        $document = (new Sale($setting_instance->assistant->crud->connection))->get_sale_document($_REQUEST['document_id'] ?? '');
        if ($document){


    ?>

    <div class="text-center">
        <img src="<?php echo $software_info['logo'] ?>" height="100px">
        <address class="display-block">
            <?php echo $document['branch_name']; ?>
        </address>
        <span class="display-block"><?php echo $software_info['company_name'] ?></span>

    </div>
    <table >
        <tr>
            <th>Bill no</th>
            <th>:</th>
            <th><?php echo $document['member_id'] ?></th>
        </tr>
        <tr>
            <td>Date</td>
            <td>:</td>
            <td>
                <?php echo $document['issue_date'] ?>
            </td>
        </tr>
        <tr>
            <td>Customer id</td>
            <td>:</td>
            <td><?php echo $document['receiver_id']; ?></td>
        </tr>
        <tr>
            <td>Customer name</td>
            <td>:</td>
            <td><?php echo $document['receiver_company_name']; ?></td>
        </tr>
    </table>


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
        <?php foreach ($document['items'] as $index => $item){?>
        <tr >
            <td>
                <?php echo $index + 1; ?>.
            </td>
            <td>
                <?php
                echo $item['name'];
                if ($setting_instance->item_additional_fields['size']) {
                    echo " - " . $item['size'];
                }
                if ($setting_instance->item_additional_fields['inventory_type']) {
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
            <th class="text-right"><?php echo $document['actual_total_price']; ?> <?php echo $software_info['currency']; ?></th>
        </tr>
        <?php if ($document['total_vat'] > 0){ ?>
        <tr>
            <th >Vat</th>
            <th>:</th>
            <th class="text-right"><?php echo $document['total_vat']; ?> <?php echo $software_info['currency']; ?></th>
        </tr>
        <?php } ?>

        <?php if ($document['flat_discount'] > 0){ ?>
            <tr>
                <th>Discount</th>
                <th>:</th>
                <th class="text-right"><?php echo $document['flat_discount']; ?> <?php echo $software_info['currency']; ?></th>
            </tr>
        <?php } ?>

        <?php if ($document['bonus_total'] > 0){ ?>
        <tr>
            <th >Promotional discount</th>
            <th>:</th>
            <th class="text-right"><?php echo $document['bonus_total']; ?> <?php echo $software_info['currency']; ?></th>
        </tr>
        <?php } ?>


        <tr>
            <th>Net payable amount</th>
            <th>:</th>
            <th class="text-right"><?php echo $document['net_payable_amount']; ?> <?php echo $software_info['currency']; ?></th>
        </tr>

    </table>

    <?php
        $item_discounts = (new ArrayAction())->query_in_array($document['items'],array(
            "bonus_amount" => 0
        ),true,'>');

        if ($item_discounts){

    ?>

    <p class="uk-text-center pos-border-heading">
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



    <?php } else{?>
    <h1>Document not found!</h1>
    <?php } ?>


</body>
</html>