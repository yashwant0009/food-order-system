<?php

include '../config/db.php';
include '../includes/session.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: ../cart.php");
    exit;
}

$cart_id = intval($_GET['id']);
$customer_id = $_SESSION['customer_id'];

$stmt = mysqli_prepare(
    $conn,
    "DELETE FROM cart
     WHERE cart_id = ? AND customer_id = ?"
);

mysqli_stmt_bind_param($stmt, "ii", $cart_id, $customer_id);
mysqli_stmt_execute($stmt);

header("Location: ../cart.php");
exit;

?>