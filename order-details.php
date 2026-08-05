<?php

include 'config/db.php';
include 'includes/session.php';
include 'includes/header.php';
include 'includes/navbar.php';


if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}


if (!isset($_GET['id'])) {
    header("Location: my-orders.php");
    exit;
}


$order_id = intval($_GET['id']);
$customer_id = $_SESSION['customer_id'];


// Get order details

$stmt = mysqli_prepare(
    $conn,
    "SELECT *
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

$orderResult = mysqli_stmt_get_result($stmt);


if(mysqli_num_rows($orderResult) == 0){

    die("Order not found");

}


$order = mysqli_fetch_assoc($orderResult);



// Get order items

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


$items = mysqli_stmt_get_result($itemStmt);


?>


<div class="container py-5">


<h2 class="mb-4">
Order Details #<?= $order_id; ?>
</h2>


<div class="card mb-4">

<div class="card-body">


<p>
<strong>Status:</strong>

<span class="badge bg-warning">

<?= $order['order_status']; ?>

</span>

</p>


<p>
<strong>Payment:</strong>
<?= $order['payment_method']; ?>
</p>


<p>
<strong>Address:</strong>
<?= htmlspecialchars($order['delivery_address']); ?>
</p>


</div>

</div>



<table class="table table-bordered">


<thead class="table-dark">

<tr>

<th>Image</th>
<th>Food</th>
<th>Quantity</th>
<th>Price</th>
<th>Total</th>

</tr>

</thead>


<tbody>


<?php while($item = mysqli_fetch_assoc($items)){ ?>


<tr>


<td>

<?php if(!empty($item['image'])){ ?>

<img 
src="assets/uploads/foods/<?= $item['image']; ?>"
width="80"
height="80"
style="object-fit:cover;border-radius:8px;">

<?php } ?>

</td>


<td>
<?= htmlspecialchars($item['food_name']); ?>
</td>


<td>
<?= $item['quantity']; ?>
</td>


<td>
₹ <?= number_format($item['price'],2); ?>
</td>


<td>
₹ <?= number_format($item['price'] * $item['quantity'],2); ?>
</td>


</tr>


<?php } ?>


</tbody>


</table>



<h3 class="text-end text-success">

Grand Total:
₹ <?= number_format($order['total_amount'],2); ?>

</h3>


<a href="my-orders.php" class="btn btn-secondary">

← Back To Orders

</a>


</div>


<?php include 'includes/footer.php'; ?>