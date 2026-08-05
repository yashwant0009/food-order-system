<?php

include '../config/db.php';
include '../includes/session.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../cart.php");
    exit;
}

$cart_id = intval($_POST['cart_id']);
$quantity = max(1, intval($_POST['quantity']));
$customer_id = $_SESSION['customer_id'];

$stmt = mysqli_prepare(
    $conn,
    "UPDATE cart
     SET quantity = ?
     WHERE cart_id = ? AND customer_id = ?"
);

mysqli_stmt_bind_param($stmt, "iii", $quantity, $cart_id, $customer_id);
mysqli_stmt_execute($stmt);

header("Location: ../cart.php");
exit;