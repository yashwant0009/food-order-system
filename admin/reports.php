<?php

include '../config/db.php';

include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';

/* Dashboard Statistics */

$totalOrders = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM orders"
    )
)['total'];

$totalCustomers = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM customers"
    )
)['total'];

$totalFoods = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM foods"
    )
)['total'];

$totalCategories = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM categories"
    )
)['total'];

$totalRevenue = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT IFNULL(SUM(total_amount),0) AS revenue
         FROM orders
         WHERE payment_status='Paid'"
    )
)['revenue'];

$pendingOrders = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM orders
         WHERE order_status='Pending'"
    )
)['total'];

?>

<div class="content">

<div class="container-fluid">

<h2 class="mb-4">

Reports Dashboard

</h2>

<div class="row">
<div class="col-md-4 mb-4">

<div class="card bg-primary text-white shadow">

<div class="card-body">

<h5>Total Orders</h5>

<h2><?= $totalOrders; ?></h2>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card bg-success text-white shadow">

<div class="card-body">

<h5>Total Revenue</h5>

<h2>₹ <?= number_format($totalRevenue,2); ?></h2>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card bg-info text-white shadow">

<div class="card-body">

<h5>Total Customers</h5>

<h2><?= $totalCustomers; ?></h2>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card bg-warning text-dark shadow">

<div class="card-body">

<h5>Total Foods</h5>

<h2><?= $totalFoods; ?></h2>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card bg-secondary text-white shadow">

<div class="card-body">

<h5>Total Categories</h5>

<h2><?= $totalCategories; ?></h2>

</div>

</div>

</div>

<div class="col-md-4 mb-4">

<div class="card bg-danger text-white shadow">

<div class="card-body">

<h5>Pending Orders</h5>

<h2><?= $pendingOrders; ?></h2>

</div>

</div>

</div>

</div>

<hr>

<div class="card shadow">

<div class="card-header bg-dark text-white">

<h4>Quick Summary</h4>

</div>

<div class="card-body">

<ul class="list-group">

<li class="list-group-item d-flex justify-content-between">

<span>Total Orders</span>

<strong><?= $totalOrders; ?></strong>

</li>

<li class="list-group-item d-flex justify-content-between">

<span>Total Revenue</span>

<strong>₹ <?= number_format($totalRevenue,2); ?></strong>

</li>

<li class="list-group-item d-flex justify-content-between">

<span>Total Customers</span>

<strong><?= $totalCustomers; ?></strong>

</li>

<li class="list-group-item d-flex justify-content-between">

<span>Total Foods</span>

<strong><?= $totalFoods; ?></strong>

</li>

<li class="list-group-item d-flex justify-content-between">

<span>Total Categories</span>

<strong><?= $totalCategories; ?></strong>

</li>

<li class="list-group-item d-flex justify-content-between">

<span>Pending Orders</span>

<strong><?= $pendingOrders; ?></strong>

</li>

</ul>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>
