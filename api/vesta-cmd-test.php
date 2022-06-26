<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 6/26/2022
 * Time: 12:09 PM
 */

$sub_domain = "";
if (isset($argv)){
    parse_str($argv[1],$params);
    $sub_domain=$params['sub_domain'];
}
elseif (isset($_REQUEST['sub_domain'])){
    $sub_domain=$_REQUEST['sub_domain'];
}

$main_domain = "digitcare.click";

$domain = $sub_domain.".".$main_domain;

$output=null;
$retval=null;
$command = "
rm -rf /home/admin/web/$domain/public_html/{,.[!.],..?}*;
rm /home/admin/web/$domain/public_html;
rm -d /home/admin/web/$domain/public_html;
ln -s /home/admin/web/$main_domain/public_html /home/admin/web/$domain

";
//
echo "<pre>".$command;
exec($command, $output, $retval);

// Check result
if($retval == 0) {
    echo "Soft link has been successfuly created\n ";
} else {
    echo "Query returned error code: " .$retval. "\n ";
}
