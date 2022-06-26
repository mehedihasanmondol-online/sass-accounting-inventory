<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 6/26/2022
 * Time: 12:09 PM
 */

$output=null;
$retval=null;
exec('
rm -rfv /home/admin/web/company1.digitcare.click/public_html/{*,.*};
rm -d /home/admin/web/company1.digitcare.click/public_html;
cd /home/admin/web/company1.digitcare.click;
ln -s /home/admin/web/digitcare.click/public_html 

    ', $output, $retval);
echo "Returned with status $retval and output:\n";
print_r($output);
