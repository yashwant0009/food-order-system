<?php

include '../../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: ../categories.php");
    exit;
}

$id = intval($_GET['id']);

// Get image name
$stmt = mysqli_prepare($conn, "SELECT category_image FROM categories WHERE category_id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {

    if (!empty($row['category_image'])) {

        $image = "../../assets/uploads/categories/" . $row['category_image'];

        if (file_exists($image)) {
            unlink($image);
        }

    }

}

// Delete category
$stmt = mysqli_prepare($conn, "DELETE FROM categories WHERE category_id=?");
mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

header("Location: ../categories.php");
exit;

?>