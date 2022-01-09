<?php
require_once 'db_create.php';
$myQuery = "SELECT * FROM subscribers ";
$result = $db->query($myQuery)->fetchAll(PDO::FETCH_ASSOC);
header('Content-Type: application/json');
echo json_encode($result);