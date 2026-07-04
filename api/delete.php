<?php
include "../config.php";

$allowedMethod = 'DELETE';
include "helpers/checkMethod.php";

#cek login
include "helpers/checkLogin.php";
include "helpers/response.php";


# Ambil data delete
$body = file_get_contents("php://input");

parse_str($body, $data);

$photo_id = (int) $data['photo_id'];
$user_id = $_SESSION['user']['id'];

# cari foto
$query = "SELECT * FROM photos where id = '$photo_id' AND user_id = '$user_id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 0) {
    response(404, "error", "Photo not found");
}

#hapus file
$photo = mysqli_fetch_assoc($result);
$filePath = "../" . $photo['file_path'];

if (file_exists($filePath)) {
    unlink($filePath);
}

# hapus database
$deleteQuery = "DELETE FROM photos WHERE id = '$photo_id' AND user_id = '$user_id'";
if (!mysqli_query($conn, $deleteQuery)) {
    response(500, "error", "Database error");
}

# response
response(200, "success", "Photo deleted successfully");
?>