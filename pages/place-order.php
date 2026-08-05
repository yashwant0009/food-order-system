<?php

include '../config/db.php';
include '../includes/session.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: ../checkout.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

$delivery_address = trim($_POST['address']);
$payment_method = trim($_POST['payment_method']);
$total_amount = floatval($_POST['grand_total']);

if (
    empty($delivery_address) ||
    empty($payment_method) ||
    $total_amount <= 0
) {
    die("Invalid Order Details.");
}

/* Payment Status */

if ($payment_method == "Cash on Delivery") {

    $payment_status = "Pending";

} else {

    $payment_status = "Paid";

}

/* Order Status */

$order_status = "Pending";

/* Start Transaction */

mysqli_begin_transaction($conn);

try {

    /* Insert Into Orders */

    $orderStmt = mysqli_prepare(
        $conn,
        "INSERT INTO orders
        (
            customer_id,
            total_amount,
            payment_method,
            payment_status,
            order_status,
            delivery_address
        )
        VALUES
        (?,?,?,?,?,?)"
    );

    mysqli_stmt_bind_param(
        $orderStmt,
        "idssss",
        $customer_id,
        $total_amount,
        $payment_method,
        $payment_status,
        $order_status,
        $delivery_address
    );

    if (!mysqli_stmt_execute($orderStmt)) {
        throw new Exception(mysqli_stmt_error($orderStmt));
    }

    $order_id = mysqli_insert_id($conn);

    /* Insert Into Payments */

    $paymentStmt = mysqli_prepare(
        $conn,
        "INSERT INTO payments
        (
            order_id,
            payment_method,
            amount,
            payment_status
        )
        VALUES
        (?,?,?,?)"
    );

    if ($payment_method == "Cash on Delivery") {

        $paymentResult = "Pending";

    } else {

        $paymentResult = "Success";

    }

    mysqli_stmt_bind_param(
        $paymentStmt,
        "isds",
        $order_id,
        $payment_method,
        $total_amount,
        $paymentResult
    );

    if (!mysqli_stmt_execute($paymentStmt)) {
        throw new Exception(mysqli_stmt_error($paymentStmt));
    }

    /* Read Customer Cart */

    $cartStmt = mysqli_prepare(
        $conn,
        "SELECT
            food_id,
            quantity
        FROM cart
        WHERE customer_id=?"
    );

    mysqli_stmt_bind_param(
        $cartStmt,
        "i",
        $customer_id
    );

    mysqli_stmt_execute($cartStmt);

    $cartResult = mysqli_stmt_get_result($cartStmt);

        /* Insert Into Order Items */

    while ($cart = mysqli_fetch_assoc($cartResult)) {

        $food_id = $cart['food_id'];
        $quantity = $cart['quantity'];

        /* Get Current Food Price */

        $foodStmt = mysqli_prepare(
            $conn,
            "SELECT price
             FROM foods
             WHERE food_id=?"
        );

        mysqli_stmt_bind_param(
            $foodStmt,
            "i",
            $food_id
        );

        mysqli_stmt_execute($foodStmt);

        $foodResult = mysqli_stmt_get_result($foodStmt);

        if (mysqli_num_rows($foodResult) == 0) {
            throw new Exception("Food not found.");
        }

        $food = mysqli_fetch_assoc($foodResult);

        $price = $food['price'];

        /* Insert Order Item */

        $itemStmt = mysqli_prepare(
            $conn,
            "INSERT INTO order_items
            (
                order_id,
                food_id,
                quantity,
                price
            )
            VALUES
            (?,?,?,?)"
        );

        mysqli_stmt_bind_param(
            $itemStmt,
            "iiid",
            $order_id,
            $food_id,
            $quantity,
            $price
        );

        if (!mysqli_stmt_execute($itemStmt)) {
            throw new Exception(mysqli_stmt_error($itemStmt));
        }
    }

    /* Clear Cart */

    $deleteStmt = mysqli_prepare(
        $conn,
        "DELETE FROM cart
         WHERE customer_id=?"
    );

    mysqli_stmt_bind_param(
        $deleteStmt,
        "i",
        $customer_id
    );

    if (!mysqli_stmt_execute($deleteStmt)) {
        throw new Exception(mysqli_stmt_error($deleteStmt));
    }

    /* Commit Transaction */

    mysqli_commit($conn);

    header("Location: ../order-success.php?order_id=" . $order_id);
    exit;

} catch (Exception $e) {

    mysqli_rollback($conn);

    die("Order Failed : " . $e->getMessage());

}

?>