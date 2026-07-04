<?php
include "../config.php";

$allowedMethod = 'POST';
include "helpers/checkMethod.php";

# cek apakah user sudah login
include "helpers/checkLogin.php";
include "helpers/response.php";

# ambil data
$photo = $_FILES['photo'];
$caption = trim($_POST['caption']);

# validasi
if ($photo['error']) {
    response(400, "error", "Please upload a photo");
}

#upload file

$fileName = date('Ymd_His') . '_' . basename($photo['name']);

$localDir = $photo['tmp_name'];

$uploadDir = "../uploads/" . $fileName;

$filePath = "uploads/" . $fileName;

$upload = move_uploaded_file($localDir, $uploadDir);

if (!$upload) {
    response(500, "error", "Failed to upload a photo");
}

# simpan database
$user_id = $_SESSION['user']['id'];

$fileName = mysqli_real_escape_string($conn, $fileName);
$filePath = mysqli_real_escape_string($conn, $filePath);
$caption = mysqli_real_escape_string($conn, $caption);

$query = "INSERT INTO photos (user_id, file_name, file_path, caption) VALUES ('$user_id', '$fileName', '$filePath', '$caption')";

if (!mysqli_query($conn, $query)) {
    response(500, "error", "Database error");
}

# response
response(201, "success", "Photo uploaded successfully");
?>