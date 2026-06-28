<?php
include_once 'components/header.php';
include_once 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header('location: index.php');
}

$user = $_SESSION['user'];

$user_id = $user['id'];
$query = "SELECT * FROM photos WHERE user_id = $user_id ORDER BY id DESC";
$result = mysqli_query($conn, $query);

?>

<div class="container bg-white mt-4 p-4 rounded shadow-sm">
    <div class="row">
        <div class="col-md-6">
            <h2> Welcome, <?= htmlspecialchars($user['username']) ?>! 👋 </h2>
        </div>

        <div class="col-md-6">
            <div class="d-flex justify-content-md-end gap-2">
                <a href="create.php" class="link">
                    <button type="button" class="btn btn-warning">
                        <i class="bi bi-plus"></i> Add
                    </button>
                </a>
                <a href="logout.php" class="link">
                    <button type="button" class="btn btn-outline-warning">Logout</button>
                </a>
            </div>
        </div>
    </div>

    <hr class="my-4">

    <div class="row g-4 mt-4">

        <?php while ($photo = mysqli_fetch_assoc($result)) { ?>

            <!-- FOTO -->
            <div class="col-6 col-md-4 col-lg-3">
                <img src="uploads/<?= htmlspecialchars($photo['file_name']) ?>" class="img-fluid rounded"
                    style=" width: 100%; aspect-ratio: 1/1; object-fit: cover; cursor: pointer;" data-bs-toggle="modal"
                    data-bs-target="#photoModal<?= $photo['id'] ?>">
            </div>

            <!-- MODAL -->
            <div class="modal fade" id="photoModal<?= $photo['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header border-0 pb-0">
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal">
                            </button>
                        </div>

                        <div class="modal-body pt-1">

                            <img src="uploads/<?= htmlspecialchars($photo['file_name']) ?>" class="img-fluid rounded mb-3">

                            <p>
                                <?= htmlspecialchars($photo['caption']) ?>
                            </p>

                            <div class="d-flex justify-content-end">
                                <div class="d-flex justify-content-end">

                                    <form action="delete.php" method="post">

                                        <input type="hidden" name="photo_id" value="<?= $photo['id'] ?>">

                                        <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('Delete this photo?')">

                                            <i class="bi bi-trash"></i>
                                            Delete

                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>

    </div>
</div>

<?php
include_once 'components/footer.php';
?>