<?php

include '../../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $category_name = trim($_POST['category_name']);
    $status = $_POST['status'];

    $image_name = "";

    // Check if image is selected
    if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] == 0) {

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        $file_name = $_FILES['category_image']['name'];
        $file_tmp = $_FILES['category_image']['tmp_name'];
        $file_size = $_FILES['category_image']['size'];

        $extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed)) {
            die("Only JPG, JPEG, PNG and WEBP images are allowed.");
        }

        if ($file_size > 2 * 1024 * 1024) {
            die("Image size must be less than 2MB.");
        }

        $image_name = time() . "_" . uniqid() . "." . $extension;

        move_uploaded_file(
            $file_tmp,
            "../../assets/uploads/categories/" . $image_name
        );
    }

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO categories(category_name, category_image, status)
         VALUES(?,?,?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $category_name,
        $image_name,
        $status
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: ../categories.php");
        exit;

    } else {

        echo "Error : " . mysqli_error($conn);

    }

}

?>

<?php

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/topbar.php';

?>

<div class="content">

    <div class="container-fluid">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">
                    Add New Category
                </h4>

            </div>

            <div class="card-body">

                <form action="" method="POST" enctype="multipart/form-data">

                    <div class="mb-3">

                        <label class="form-label">

                            Category Name

                        </label>

                        <input
                            type="text"
                            name="category_name"
                            class="form-control"
                            placeholder="Enter Category Name"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Category Image

                        </label>

                        <input
                            type="file"
                            name="category_image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Status

                        </label>

                        <select
                            name="status"
                            class="form-select"
                            required>

                            <option value="Active">

                                Active

                            </option>

                            <option value="Inactive">

                                Inactive

                            </option>

                        </select>

                    </div>

                    <button
                        type="submit"
                        class="btn btn-success">

                        <i class="bi bi-check-circle"></i>

                        Save Category

                    </button>

                    <a
                        href="../categories.php"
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