<?php
include "../config.php";

$allowedMethod = 'POST';
include "helpers/checkMethod.php";
include "helpers/response.php";


# ambil data
$email = trim($_POST['email']);
$password = trim($_POST['password']);

# validasi
if (empty($email)) {
    response(400, "error", "Email cannot be blank");
}

if (empty($password)) {
    response(400, "error", "Password cannot be blank");
}

# cari user
$email = mysqli_real_escape_string($conn, $email);

$query = "SELECT * FROM users WHERE email = '$email'";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) === 0) {
    response(404, "error", "Email is not registered");
}

$user = mysqli_fetch_assoc($result);

# cek password

if (!password_verify($password, $user['password'])) {
    response(401, "error", "Email and password do not match");
}

# buat session

unset($user['password'], $user['created_at']);

$_SESSION['user'] = $user;

# response
response(200, "success", "Login successful", $user);

?>