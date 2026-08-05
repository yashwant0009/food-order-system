<?php

include '../config/db.php';
include '../includes/session.php';
include '../includes/header.php';
include '../includes/navbar.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../login.php");
    exit;
}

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
    WHERE customer_id=?
    ORDER BY order_date DESC"
);

mysqli_stmt_bind_param($stmt, "i", $customer_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

?>

<div class="container py-5">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>📦 My Orders</h2>

<a href="../pages/menu.php" class="btn btn-primary">

Continue Shopping

</a>

</div>

<?php if(mysqli_num_rows($result)>0){ ?>

<div class="card shadow">

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">

<tr>

<th>Order ID</th>

<th>Date</th>

<th>Total</th>

<th>Payment</th>

<th>Payment Status</th>

<th>Order Status</th>

<th width="120">Action</th>

</tr>

</thead>

<tbody>
    <?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td>

#<?= $row['order_id']; ?>

</td>

<td>

<?= date("d M Y h:i A", strtotime($row['order_date'])); ?>

</td>

<td>

₹ <?= number_format($row['total_amount'],2); ?>

</td>

<td>

<?= htmlspecialchars($row['payment_method']); ?>

</td>

<td>

<?php

if($row['payment_status']=="Paid")
{
    echo "<span class='badge bg-success'>Paid</span>";
}
else
{
    echo "<span class='badge bg-warning text-dark'>Pending</span>";
}

?>

</td>

<td>

<?php

switch($row['order_status'])
{

case "Pending":
echo "<span class='badge bg-secondary'>Pending</span>";
break;

case "Preparing":
echo "<span class='badge bg-info'>Preparing</span>";
break;

case "Out for Delivery":
echo "<span class='badge bg-primary'>Out for Delivery</span>";
break;

case "Delivered":
echo "<span class='badge bg-success'>Delivered</span>";
break;

case "Cancelled":
echo "<span class='badge bg-danger'>Cancelled</span>";
break;

default:
echo "<span class='badge bg-dark'>".$row['order_status']."</span>";

}

?>

</td>

<td>

<a
href="order-details.php?id=<?= $row['order_id']; ?>"
class="btn btn-sm btn-primary">

View

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<?php } else { ?>

<div class="alert alert-info">

<h5>No Orders Found</h5>

<p>

You haven't placed any orders yet.

</p>

<a
href="../pages/menu.php"
class="btn btn-success">

Browse Menu

</a>

</div>

<?php } ?>

</div>

<?php include '../includes/footer.php'; ?>