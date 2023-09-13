<?php
$str = "1	2021-02-06 21:59:47	0	1		0	0	
1	2021-02-06 21:59:49	0	1		0	0	
1	2021-02-06 21:59:54	0	1		0	0	
1	2021-02-06 22:01:01	0	1		0	0	
1	2021-02-06 22:01:05	0	1		0	0	
1	2021-02-06 22:02:06	0	1		0	0	";

$lines = explode("\n",$str);
$records = array();
foreach ($lines as $line){
    $error_found = 0;
    $att_method = array(
        "1" => "0",
        "2" => "1",
        "0" => "2",
    );
    $line_parts = explode("\t",$line);
    if (count($line_parts) > 5){
        $records[] = array(
            "enrollid" => $line_parts[0],
            "time" => $line_parts[1],
            "mode" => $att_method[$line_parts[3]],
            "inout" => 0,
            "event" => 0,
        );

    }

}

echo "<pre>";
print_r($records);
