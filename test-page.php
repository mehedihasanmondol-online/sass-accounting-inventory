<?php
function amount($amount,$decimal_digit=2,$return_number=false,$separator=""){

    if (!$amount){
        $amount = 0;
    }

    $amount = number_format($amount,$decimal_digit,'.','');
    if ($return_number){
        $amount += 0 ;
    }

    return $amount;

}

echo $amount = amount(9999999999999.698,2);
echo "<br>";
echo $amount = amount($amount,2);

//
//

?>

<?php
$servername = "localhost";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$servername;dbname=test", $username, $password);


//    $str = 19999999999.23444895898;
//    echo $str."<br>";
//    print substr(strrchr($str, "."), 1);

//    $amount = number_format(999999999999999.3548,2,'.','');
//    echo $amount;

//    print_r(number_format(999999999999999.3548,4));
//    $query = $conn->prepare("update sales set amount = :amount where user_id = :id");
//    $query->execute(array(
//        ":amount" => $amount,
//        ":id" => 1
//    ));



















    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//    echo "Connected successfully";
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
