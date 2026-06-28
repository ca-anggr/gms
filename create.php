<?php
include_once 'components/header.php';
include_once 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header('location: index.php');
}

$errors = [];
if (isset($_POST['add'])) {
    $photo = $_FILES['photo'];
    $caption = trim($_POST['caption']);

    if ($photo['error']) {
        $errors[] = "Upload your photo";
    }

    if (empty($errors)) {
        $isUpload = false;
        $fileName = date('Ymd_His') . '_' . trim($photo['name']);
        $localDir = $photo['tmp_name'];

        $uploadDir = "uploads/{$fileName}";
        $filePath = $uploadDir;

        $upload = move_uploaded_file($localDir, $uploadDir);
    }
    if ($upload) {
        $isUpload = true;
    }
    if ($isUpload) {
        $user_id = $_SESSION['user']['id'];
        $fileName = mysqli_real_escape_string($conn, $fileName);
        $caption = mysqli_real_escape_string($conn, $caption);

        $query = "INSERT INTO photos (user_id, file_name, file_path, caption) VALUES ('$user_id', '$fileName', '$filePath', '$caption')";

        if (mysqli_query($conn, $query)) {
            header('location: dashboard.php');
        }

    }
}

?>

<div class="container">
    <div class="row">
        <div class="col d-flex justify-content-center align-items-center vh-100 p-5">
            <div class="card" style="width: 50vw;">
                <div class="card-body">
                    <h4 class="card-title text-center mb-3">Add Photo</h4>
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Photo</label>
                            <input class="form-control" type="file" id="formFile" name="photo">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Caption</label>
                            <textarea class="form-control" name="caption" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" name="add">Add</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include_once 'components/footer.php';
?>