<?php
include_once 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header('location:  index.php');
}

if (($_SERVER['REQUEST_METHOD']) !== 'POST') {
    header('location: dashboard.php');
}

$user_id = $_SESSION['user']['id'];
$photo_id = (int) $_POST['photo_id'];

$query = "SELECT * FROM photos where id = '$photo_id' AND user_id = '$user_id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 0) {
    header('location: dashboard.php ');
}

$photo = mysqli_fetch_assoc($result);
$filePath = $photo['file_path'];
if (file_exists($filePath)) {
    unlink($filePath);
}

$deleteQuery = "DELETE FROM photos WHERE id = '$photo_id' AND user_id = '$user_id'";
mysqli_query($conn, $deleteQuery);
header('location: dashboard.php')
    ?>