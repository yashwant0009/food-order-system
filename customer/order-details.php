<?php

include '../config/db.php';
include '../includes/session.php';
include '../includes/header.php';
include '../includes/navbar.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit;
}

$order_id = intval($_GET['id']);
$customer_id = $_SESSION['customer_id'];

/* Order Details */

$orderStmt = mysqli_prepare(
    $conn,
    "SELECT *
     FROM orders
     WHERE order_id = ?
     AND customer_id = ?"
);

mysqli_stmt_bind_param(
    $orderStmt,
    "ii",
    $order_id,
    $customer_id
);

mysqli_stmt_execute($orderStmt);

$orderResult = mysqli_stmt_get_result($orderStmt);

if (mysqli_num_rows($orderResult) == 0) {
    die("Order Not Found");
}

$order = mysqli_fetch_assoc($orderResult);

/* Ordered Items */

$itemStmt = mysqli_prepare(
    $conn,
    "SELECT
        order_items.quantity,
        order_items.price,
        foods.food_name,
        foods.image
     FROM order_items
     INNER JOIN foods
        ON order_items.food_id = foods.food_id
     WHERE order_items.order_id = ?"
);

mysqli_stmt_bind_param(
    $itemStmt,
    "i",
    $order_id
);

mysqli_stmt_execute($itemStmt);

$itemResult = mysqli_stmt_get_result($itemStmt);

?>

<div class="container py-5">

<div class="d-flex justify-content-between mb-4">

<h2>

Order #<?= $order['order_id']; ?>

</h2>

<a
href="orders.php"
class="btn btn-secondary">

Back

</a>

</div>

<div class="card shadow">

<div class="card-body">

<h5 class="mb-3">

Delivery Address

</h5>

<p>

<?= nl2br(htmlspecialchars($order['delivery_address'])); ?>

</p>

<hr>

<table class="table table-bordered">

<thead class="table-dark">

<tr>

<th>Image</th>

<th>Food</th>

<th>Price</th>

<th>Qty</th>

<th>Total</th>

</tr>

</thead>

<tbody>

<?php

$grandTotal = 0;

while($item = mysqli_fetch_assoc($itemResult))
{

    $subTotal = $item['price'] * $item['quantity'];

    $grandTotal += $subTotal;

?>

<tr>

<td width="120">

<?php if(!empty($item['image'])){ ?>

<img
src="../assets/uploads/foods/<?= htmlspecialchars($item['image']); ?>"
width="80"
height="80"
style="object-fit:cover;border-radius:8px;">

<?php } else { ?>

No Image

<?php } ?>

</td>

<td>

<?= htmlspecialchars($item['food_name']); ?>

</td>

<td>

₹ <?= number_format($item['price'],2); ?>

</td>

<td>

<?= $item['quantity']; ?>

</td>

<td>

₹ <?= number_format($subTotal,2); ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<hr>

<div class="row">

<div class="col-md-6">

<h5>Payment Information</h5>

<p>

<strong>Method:</strong>

<?= htmlspecialchars($order['payment_method']); ?>

</p>

<p>

<strong>Payment Status:</strong>

<?php

if($order['payment_status']=="Paid")
{

echo "<span class='badge bg-success'>Paid</span>";

}
else
{

echo "<span class='badge bg-warning text-dark'>Pending</span>";

}

?>

</p>

</div>

<div class="col-md-6 text-end">

<h5>Order Status</h5>

<?php

switch($order['order_status'])
{

case "Pending":

echo "<span class='badge bg-secondary fs-6'>Pending</span>";

break;

case "Preparing":

echo "<span class='badge bg-info fs-6'>Preparing</span>";

break;

case "Out for Delivery":

echo "<span class='badge bg-primary fs-6'>Out for Delivery</span>";

break;

case "Delivered":

echo "<span class='badge bg-success fs-6'>Delivered</span>";

break;

case "Cancelled":

echo "<span class='badge bg-danger fs-6'>Cancelled</span>";

break;

default:

echo "<span class='badge bg-dark fs-6'>".$order['order_status']."</span>";

}

?>

<h3 class="mt-4 text-success">

Grand Total

<br>

₹ <?= number_format($grandTotal,2); ?>

</h3>

</div>

</div>

</div>

</div>

</div>

<?php include '../includes/footer.php'; ?>
