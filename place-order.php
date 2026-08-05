<?php

include 'config/db.php';
include 'includes/session.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: checkout.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];
$delivery_address = trim($_POST['delivery_address']);
$payment_method = $_POST['payment_method'];
$total_amount = $_POST['total_amount'];

mysqli_begin_transaction($conn);

try {

    // Create order
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO orders
        (customer_id, total_amount, payment_method, payment_status, order_status, delivery_address, order_date)
        VALUES (?, ?, ?, 'Pending', 'Pending', ?, NOW())"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "idss",
        $customer_id,
        $total_amount,
        $payment_method,
        $delivery_address
    );

    mysqli_stmt_execute($stmt);

    $order_id = mysqli_insert_id($conn);

    // Get cart items
    $cartQuery = mysqli_prepare(
        $conn,
        "SELECT food_id, quantity
         FROM cart
         WHERE customer_id = ?"
    );

    mysqli_stmt_bind_param($cartQuery, "i", $customer_id);
    mysqli_stmt_execute($cartQuery);

    $cartResult = mysqli_stmt_get_result($cartQuery);

    while ($item = mysqli_fetch_assoc($cartResult)) {

        // Get current food price
        $priceStmt = mysqli_prepare(
            $conn,
            "SELECT price
             FROM foods
             WHERE food_id = ?"
        );

        mysqli_stmt_bind_param($priceStmt, "i", $item['food_id']);
        mysqli_stmt_execute($priceStmt);

        $priceResult = mysqli_stmt_get_result($priceStmt);
        $food = mysqli_fetch_assoc($priceResult);

        $price = $food['price'];

        // Insert order item
        $insertItem = mysqli_prepare(
            $conn,
            "INSERT INTO order_items
            (order_id, food_id, quantity, price)
            VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $insertItem,
            "iiid",
            $order_id,
            $item['food_id'],
            $item['quantity'],
            $price
        );

        mysqli_stmt_execute($insertItem);
    }

    // Clear cart
    $deleteCart = mysqli_prepare(
        $conn,
        "DELETE FROM cart
         WHERE customer_id = ?"
    );

    mysqli_stmt_bind_param($deleteCart, "i", $customer_id);
    mysqli_stmt_execute($deleteCart);

    mysqli_commit($conn);

    header("Location: order-success.php?order_id=" . $order_id);
    exit;

} catch (Exception $e) {

    mysqli_rollback($conn);

    die("Order failed: " . $e->getMessage());
}