<?php
include "../config.php";

$allowedMethod = 'POST';
include "helpers/checkMethod.php";

# cek login
$allowedMethod = 'POST';
include "helpers/checkLogin.php";
include "helpers/response.php";

# delete session
$_SESSION = [];
session_unset();
session_destroy();

response(200, "Success", "Logout Successful");


?>