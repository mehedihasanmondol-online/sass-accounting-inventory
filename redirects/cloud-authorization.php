<?php
require_once(dirname(__FILE__) . '/../define.php');
require_once(PROJECT_ROOT."controllers/packages/vendor/autoload.php");

(new CloudAuthorization())->authorization($_SESSION['authorization_requirement']['category'] ?? $_REQUEST['category'],$_SESSION['authorization_requirement']['user'] ?? $_REQUEST['user']);
?>