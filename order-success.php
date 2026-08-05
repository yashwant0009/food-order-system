<?php

include 'config/db.php';
include 'includes/session.php';
include 'includes/header.php';
include 'includes/navbar.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit;
}

$order_id = intval($_GET['order_id']);
$customer_id = $_SESSION['customer_id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        order_id,
        total_amount,
        payment_method,
        payment_status,
        order_status,
        order_date
     FROM orders
     WHERE order_id = ?
     AND customer_id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $order_id,
    $customer_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("Order Not Found.");
}

$order = mysqli_fetch_assoc($result);

?>

<div class="container py-5">

<div class="card shadow">

<div class="card-body text-center">

<h1 class="text-success">

✅ Order Placed Successfully!

</h1>

<hr>

<h4>

Order ID :
<strong>

#<?= $order['order_id']; ?>

</strong>

</h4>

<p>

Order Date :

<strong>

<?= $order['order_date']; ?>

</strong>

</p>

<p>

Payment Method :

<strong>

<?= htmlspecialchars($order['payment_method']); ?>

</strong>

</p>

<p>

Payment Status :

<span class="badge bg-warning">

<?= htmlspecialchars($order['payment_status']); ?>

</span>

</p>

<p>

Order Status :

<span class="badge bg-primary">

<?= htmlspecialchars($order['order_status']); ?>

</span>

</p>

<h3 class="text-success">

Grand Total :

₹ <?= number_format($order['total_amount'], 2); ?>

</h3>

<div class="mt-4">

<a
href="pages/menu.php"
class="btn btn-success">

Continue Shopping

</a>

<a
href="customer/orders.php"
class="btn btn-dark">

My Orders

</a>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>