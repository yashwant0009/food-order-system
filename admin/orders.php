<?php

include '../config/db.php';
include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';

$query = mysqli_query(
    $conn,
    "SELECT
        orders.*,
        customers.full_name
    FROM orders
    INNER JOIN customers
        ON orders.customer_id = customers.customer_id
    ORDER BY orders.order_date DESC"
);

?>

<div class="content">

<div class="container-fluid">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>

Order Management

</h2>

</div>

<div class="card shadow">

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-hover align-middle">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Customer</th>

<th>Date</th>

<th>Total</th>

<th>Payment</th>

<th>Status</th>

<th width="200">

Action

</th>

</tr>

</thead>

<tbody>
<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>

<td>

#<?= $row['order_id']; ?>

</td>

<td>

<?= htmlspecialchars($row['full_name']); ?>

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
class="btn btn-primary btn-sm">

View

</a>

<a
href="update-order-status.php?id=<?= $row['order_id']; ?>"
class="btn btn-warning btn-sm">

Update

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>
