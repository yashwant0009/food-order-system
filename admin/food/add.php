<?php

include '../../config/db.php';
include '../includes/functions.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $food_name = clean($_POST['food_name']);
    $category_id = intval($_POST['category_id']);
    $description = clean($_POST['description']);
    $price = $_POST['price'];
    $status = $_POST['status'];

    $image = uploadImage($_FILES['image'], 'foods');

    if ($image === false) {

        $message = "<div class='alert alert-danger'>
        Invalid image. Only JPG, JPEG, PNG, WEBP files under 2MB are allowed.
        </div>";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO foods
            (category_id, food_name, description, price, image, status)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        if (!$stmt) {
            die("Prepare Failed: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param(
            $stmt,
            "issdss",
            $category_id,
            $food_name,
            $description,
            $price,
            $image,
            $status
        );

        if (mysqli_stmt_execute($stmt)) {

            header("Location: ../foods.php");
            exit;

        } else {

            $message = "<div class='alert alert-danger'>
            Database Error: " . mysqli_stmt_error($stmt) . "
            </div>";

        }

        mysqli_stmt_close($stmt);
    }
}

$categoryQuery = mysqli_query(
    $conn,
    "SELECT category_id, category_name
     FROM categories
     WHERE status='Active'
     ORDER BY category_name ASC"
);

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/topbar.php';

?>

<div class="content">

    <div class="container-fluid">

        <?= $message; ?>

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">Add New Food</h4>

            </div>

            <div class="card-body">

                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">

                        <label class="form-label">Food Name</label>

                        <input
                            type="text"
                            name="food_name"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Category</label>

                        <select
                            name="category_id"
                            class="form-select"
                            required>

                            <option value="">Select Category</option>

                            <?php while($cat = mysqli_fetch_assoc($categoryQuery)){ ?>

                                <option value="<?= $cat['category_id']; ?>">

                                    <?= htmlspecialchars($cat['category_name']); ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Description</label>

                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"
                            required></textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Price (₹)</label>

                        <input
                            type="number"
                            name="price"
                            step="0.01"
                            min="0"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Food Image</label>

                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Status</label>

                        <select
                            name="status"
                            class="form-select"
                            required>

                            <option value="Available">Available</option>

                            <option value="Unavailable">Unavailable</option>

                        </select>

                    </div>

                    <button
                        type="submit"
                        class="btn btn-success">

                        Save Food

                    </button>

                    <a
                        href="../foods.php"
                        class="btn btn-secondary">

                        Cancel

                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

<?php

include '../includes/footer.php';

?>