<?php

include '../../config/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    die("Invalid Category ID");
}

$query = "SELECT * FROM categories WHERE category_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("Category Not Found");
}

$category = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $category_name = trim($_POST['category_name']);
    $status = $_POST['status'];

    $image_name = $category['category_image'];

    if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] == 0) {

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        $extension = strtolower(pathinfo($_FILES['category_image']['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed)) {
            die("Invalid Image Format");
        }

        $new_image = time() . "_" . uniqid() . "." . $extension;

        move_uploaded_file(
            $_FILES['category_image']['tmp_name'],
            "../../assets/uploads/categories/" . $new_image
        );

        if (!empty($image_name) && file_exists("../../assets/uploads/categories/" . $image_name)) {
            unlink("../../assets/uploads/categories/" . $image_name);
        }

        $image_name = $new_image;
    }

    $update = "UPDATE categories
               SET category_name=?,
                   category_image=?,
                   status=?
               WHERE category_id=?";

    $stmt = mysqli_prepare($conn, $update);

    mysqli_stmt_bind_param(
        $stmt,
        "sssi",
        $category_name,
        $image_name,
        $status,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {

        header("Location: ../categories.php");
        exit;

    } else {

        echo "Update Failed.";

    }

}

include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/topbar.php';

?>

<div class="content">

<div class="container-fluid">

<div class="card shadow">

<div class="card-header bg-warning">

<h4 class="mb-0">

Edit Category

</h4>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label class="form-label">

Category Name

</label>

<input
type="text"
name="category_name"
class="form-control"
value="<?php echo htmlspecialchars($category['category_name']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Current Image

</label>

<br>

<?php if(!empty($category['category_image'])){ ?>

<img
src="../../assets/uploads/categories/<?php echo $category['category_image']; ?>"
width="120"
class="mb-3 rounded">

<?php } ?>

<input
type="file"
name="category_image"
class="form-control">

</div>

<div class="mb-3">

<label class="form-label">

Status

</label>

<select
name="status"
class="form-select">

<option value="Active"
<?php if($category['status']=="Active") echo "selected"; ?>>

Active

</option>

<option value="Inactive"
<?php if($category['status']=="Inactive") echo "selected"; ?>>

Inactive

</option>

</select>

</div>

<button
class="btn btn-success"
type="submit">

Update Category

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