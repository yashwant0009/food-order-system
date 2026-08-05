<?php

include 'config/db.php';
include 'includes/session.php';
include 'includes/header.php';
include 'includes/navbar.php';


if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}


$customer_id = $_SESSION['customer_id'];


$stmt = mysqli_prepare(
    $conn,
    "SELECT *
     FROM orders
     WHERE customer_id = ?
     ORDER BY order_date DESC"
);


mysqli_stmt_bind_param(
    $stmt,
    "i",
    $customer_id
);


mysqli_stmt_execute($stmt);


$result = mysqli_stmt_get_result($stmt);

?>


<div class="container py-5">


<h2 class="mb-4">
📦 My Orders
</h2>


<?php if(mysqli_num_rows($result) > 0){ ?>


<table class="table table-bordered table-hover">


<thead class="table-dark">

<tr>

<th>Order ID</th>
<th>Date</th>
<th>Total</th>
<th>Payment</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>


<tbody>


<?php while($order = mysqli_fetch_assoc($result)){ ?>


<tr>


<td>
#<?= $order['order_id']; ?>
</td>


<td>
<?= date('d M Y', strtotime($order['order_date'])); ?>
</td>


<td>
₹ <?= number_format($order['total_amount'],2); ?>
</td>


<td>
<?= $order['payment_method']; ?>
</td>


<td>

<span class="badge bg-warning text-dark">

<?= $order['order_status']; ?>

</span>

</td>


<td>

<a href="order-details.php?id=<?= $order['order_id']; ?>"
class="btn btn-primary btn-sm">

View

</a>

</td>


</tr>


<?php } ?>


</tbody>


</table>


<?php } else { ?>


<div class="alert alert-info">

You have not placed any orders yet.

</div>


<a href="pages/menu.php" class="btn btn-success">

Order Food

</a>


<?php } ?>


</div>


<?php include 'includes/footer.php'; ?>