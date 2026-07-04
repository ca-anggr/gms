<?php
include "../config.php";

$allowedMethod = 'GET';
include "helpers/checkMethod.php";

# cek apakah user sudah login
include "helpers/checkLogin.php";
include "helpers/response.php";

$user = $_SESSION['user'];
$user_id = $user['id'];

$query = "SELECT * FROM photos WHERE user_id = $user_id ORDER BY id DESC";

$result = mysqli_query($conn, $query);

$photos = [];

while ($row = mysqli_fetch_assoc($result)) {
    $photos[] = $row;
}

response(200, "Success", "Photo retrieved successfully", $photos);

?>