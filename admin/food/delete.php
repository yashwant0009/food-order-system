<?php

include '../../config/db.php';
include '../includes/functions.php';

if (!isset($_GET['id'])) {
    header("Location: ../foods.php");
    exit;
}

$id = intval($_GET['id']);

// Get image name
$stmt = mysqli_prepare($conn, "SELECT image FROM foods WHERE food_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if ($food = mysqli_fetch_assoc($result)) {

    if (!empty($food['image'])) {
        deleteImage('foods', $food['image']);
    }

}

// Delete food record
$stmt = mysqli_prepare($conn, "DELETE FROM foods WHERE food_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: ../foods.php");
exit;

?>