<?php

include '../config/db.php';

include 'includes/header.php';
include 'includes/sidebar.php';
include 'includes/topbar.php';

$categories = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM categories"));

$foods = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM foods"));

$orders = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM orders"));

$customers = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM customers"));

?>

<div class="content">

    <div class="container-fluid">

        <h2 class="mb-4">

            Dashboard

        </h2>

        <div class="row">

            <div class="col-md-3">

                <div class="card bg-primary text-white shadow">

                    <div class="card-body">

                        <h5>Total Categories</h5>

                        <h2><?= $categories ?></h2>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card bg-success text-white shadow">

                    <div class="card-body">

                        <h5>Total Foods</h5>

                        <h2><?= $foods ?></h2>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card bg-warning text-dark shadow">

                    <div class="card-body">

                        <h5>Total Orders</h5>

                        <h2><?= $orders ?></h2>
                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card bg-danger text-white shadow">

                    <div class="card-body">

                        <h5>Total Customers</h5>

                        <h2><?= $customers ?></h2>

                    </div>

                </div>

            </div>

        </div>

        <div class="card mt-4 shadow">

            <div class="card-header">

                Recent Orders

            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Customer</th>

                            <th>Food</th>

                            <th>Price</th>

                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

<?php

$query = mysqli_query($conn, "
SELECT
    orders.order_id,
    customers.full_name,
    orders.total_amount,
    orders.order_status
FROM orders
INNER JOIN customers
ON orders.customer_id = customers.customer_id
ORDER BY orders.order_id DESC
LIMIT 5
");

if(mysqli_num_rows($query) > 0){

    while($row = mysqli_fetch_assoc($query)){

?>

<tr>

    <td><?= $row['order_id']; ?></td>

    <td><?= htmlspecialchars($row['full_name']); ?></td>

    <td>₹ <?= number_format($row['total_amount'],2); ?></td>

    <td><?= htmlspecialchars($row['order_status']); ?></td>

</tr>

<?php

    }

}else{

?>

<tr>

<td colspan="4" class="text-center">

No Orders Found

</td>

</tr>

<?php } ?>

</tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php

include 'includes/footer.php';

?>