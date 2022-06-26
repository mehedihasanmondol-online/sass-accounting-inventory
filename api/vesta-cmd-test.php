<?php
/**
 * Created by PhpStorm.
 * User: bizca
 * Date: 6/26/2022
 * Time: 12:09 PM
 */

$output=null;
$retval=null;
exec('whoami', $output, $retval);
echo "Returned with status $retval and output:\n";
print_r($output);
exec ('sudo mkdir test-folder');
echo 'done';