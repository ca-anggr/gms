<?php
include_once 'components/header.php';
include_once 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$errors = [];

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email)) {
        $errors[] = "Email can not be blank";
    }
    if (empty($password)) {
        $errors[] = "Password can not be blank";
    }

    if (empty($errors)) {
        $email = mysqli_real_escape_string($conn, $email);

        $query = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) === 0) {
            $errors[] = "Email is not registered";
        } else {
            $user = mysqli_fetch_assoc($result);

            if (!password_verify($password, $user['password'])) {
                $errors[] = "Email & password don't match";
            } else {
                unset($user['password'], $user['created_at']);
                $_SESSION['user'] = $user;
                header('location: dashboard.php');
            }
        }
    }
}

?>

<div class="container">
    <div class="row">
        <div class="col d-flex justify-content-center align-items-center vh-100 p-5">
            <div class="card" style="width: 25rem; ">

                <div class="card-body">
                    <h4 class="card-title text-center mb-3">Login</h4>
                    <form action="" method="post">

                        <?php include_once 'errors.php' ?>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>
                        <button type="submit" class="btn btn-primary" name="login">Login</button>
                        <p class="text mt-2 mb-0"> Don't have acoount? <a href="register.php" class="link">Register</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once 'components/footer.php'; ?>