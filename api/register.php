<?php
include "../config.php";

$allowedMethod = 'POST';
include "helpers/checkMethod.php";
include "helpers/response.php";

# ambil data
$name = trim($_POST['name']);
$username = trim($_POST['username']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);

# validasi

if (empty($name)) {
    response(400, "error", "Name cannot be  blank");
}

if (empty($username)) {
    response(400, "error", "Username cannot be blank");
}

if (empty($email)) {
    response(400, "error", "Email cannot be blank");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    response(400, "error", "Email format is invalid");
}

if (empty($password)) {
    response(400, "error", " Password cannot be blank");
}

if (strlen($password) < 8) {
    response(400, "error", "Password must be at least 8 characters");
}

# escape data
$name = mysqli_real_escape_string($conn, $name);
$username = mysqli_real_escape_string($conn, $username);
$email = mysqli_real_escape_string($conn, $email);

$password_hash = password_hash($password, PASSWORD_DEFAULT);

# cek username dan email

$checkQuery = "SELECT * FROM users
               WHERE username = '$username'
               OR email = '$email'";

$result = mysqli_query($conn, $checkQuery);

if (mysqli_num_rows($result) > 0) {

    $user = mysqli_fetch_assoc($result);

    if ($user['username'] === $username) {
        response(409, "error", "Username already exists");
    }
    if ($user['email'] === $email) {
        response(409, "error", "Email already exist");
    }
}

# simpan user
$query = "INSERT INTO users
(name, username, email, password)

VALUES

('$name', '$username', '$email', '$password_hash')";

if (!mysqli_query($conn, $query)) {
    response(500, "error", "Database Error");
}

#response
response(201, "seccess", "User registered successfully");
?>