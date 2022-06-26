<?php
////vesta all command information for api
/// https://github.com/serghey-rodin/vesta/tree/master/bin

// Server credentials
$vst_hostname = 'digitcare.click';
$vst_username = 'admin';
$vst_password = 'Y9wy8GxvEH';
$vst_returncode = 'no';
$vst_command = 'v-add-domain';

$username = 'admin';
$sub_domain = '';
if (isset($_REQUEST['sub_domain'])){
    $sub_domain = $_REQUEST['sub_domain'];
}

if (!$sub_domain){
    echo "Domain not found";
    return;
}

// New Domain

$domain = $sub_domain.'.'.$vst_hostname;

// Prepare POST query
$postvars = array(
    'user' => $vst_username,
    'password' => $vst_password,
    'returncode' => $vst_returncode,
    'cmd' => $vst_command,
    'arg1' => $username,
    'arg2' => $domain
);

// Send POST query via cURL
$postdata = http_build_query($postvars);
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, 'https://' . $vst_hostname . ':8083/api/');
curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $postdata);
$answer = curl_exec($curl);

// Check result
if($answer == 0) {
    echo "Domain has been successfuly created\n";
} else {
    echo "Query returned error code: " .$answer. "\n";
}


// Prepare POST query
$postvars = array(
    'user' => $vst_username,
    'password' => $vst_password,
    'returncode' => $vst_returncode,
    'cmd' => 'v-add-letsencrypt-domain',
    'arg1' => $username,
    'arg2' => $domain
);

// Send POST query via cURL
$postdata = http_build_query($postvars);
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, 'https://' . $vst_hostname . ':8083/api/');
curl_setopt($curl, CURLOPT_RETURNTRANSFER,true);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $postdata);
$answer = curl_exec($curl);

// Check result
if($answer == 0) {
    echo "Encrypt has been successfuly created\n";
} else {
    echo "Query returned error code: " .$answer. "\n";
}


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
exec($command, $output, $retval);

// Check result

if ($retval != 0) {
    echo ' Soft link Error code: ', $retval;
}
else{
    echo "Soft link has been successfuly created\n ";
}


?>