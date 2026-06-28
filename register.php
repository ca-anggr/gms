<?php
include_once 'components/header.php';
include_once 'config.php';

$errors = [];
if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($name)) {
        $errors[] = "Name can not be blank";
    }
    if (empty($username)) {
        $errors[] = "Username can not be blank";
    }
    if (empty($email)) {
        $errors[] = "Email can not be blank";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email format is not valid';
    }
    if (empty($password)) {
        $errors[] = "Password can not be blank";
    }
    if (strlen($password) < 8) {
        $errors[] = "Password can not be less than 8";
    }

    if (empty($errors)) {
        $name = mysqli_real_escape_string($conn, $name);
        $username = mysqli_real_escape_string($conn, $username);
        $email = mysqli_real_escape_string($conn, $email);

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $checkQuery = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";
        $result = mysqli_query($conn, $checkQuery);

        if (mysqli_num_rows($result) > 0) {
            $user = mysqli_fetch_assoc($result);

            if ($user["username"] === $username) {
                $errors[] = "Username already exists";
            }
            if ($user["email"] === $email) {
                $errors[] = "Email already exists";
            }
        } else {
            $query = "INSERT INTO users (name, username, email, password) VALUES ('$name', '$username', '$email', '$password_hash')";

            if (mysqli_query($conn, $query)) {
                header('location: index.php');
            } else {
                echo "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<div class="container">
    <div class="row">
        <div class="col d-flex justify-content-center align-items-center vh-100 p-5">
            <div class="card" style="width: 25rem;">
                <div class="card-body">
                    <h4 class="card-title text-center mb-3">Register</h4>
                    <form action="" method="post">
                        <?php include_once 'errors.php' ?>
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>
                        <button type="submit" class="btn btn-primary mt-3 mb-3" name="register">Register</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once 'components/footer.php'; ?>