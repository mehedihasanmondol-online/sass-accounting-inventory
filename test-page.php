<?php
    $arr1 = array(
        array(
            "name" => "Hasan",
            "age" => 19,
        ),
        array(
            "name" => "Mahadi",
            "age" => 19
        )

    );
    $arr2 = array(
        array(
            "name" => "Mahadi",
            "age" => 19,
        ),
        array(
            "name" => "Hasan",
            "age" => 19,
        )

    );


    if ($arr1 != $arr2){
        echo "not matched";
    }
    else{
        echo "matched";
    }
