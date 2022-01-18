<?php
$data = array(
    "message" => "<p>customer 555 Invoice Canceled&nbsp;500.00&nbsp;</p><p>2022-01-18 00:00:00&nbsp;Unpaid&nbsp;</p>"
);
$result = strip_tags(str_replace("&nbsp;"," ",($data['message'] ?? '')));

echo "<pre>".$result;